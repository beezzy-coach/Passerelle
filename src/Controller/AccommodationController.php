<?php

namespace App\Controller;

use App\Entity\AccommodationRequest;
use App\Entity\User;
use App\Form\AccommodationRequestType;
use App\Repository\AccommodationRequestRepository;
use App\Security\AccommodationRequestVoter;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Target;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Workflow\WorkflowInterface;

/** Demandes d'aménagement de poste : saisie par le salarié, traitement par le référent puis les RH. */
#[Route('/amenagements')]
class AccommodationController extends AbstractController
{
    public const TRANSITION_LABELS = [
        'take_charge' => 'Prendre en charge',
        'forward_to_hr' => 'Transmettre aux RH',
        'refuse' => 'Refuser',
        'implement' => 'Marquer comme en place',
    ];

    public function __construct(
        #[Target('accommodation_request')] private readonly WorkflowInterface $workflow,
    ) {
    }

    #[Route('', name: 'app_accommodation')]
    public function index(AccommodationRequestRepository $requests): Response
    {
        /** @var User $user */
        $user = $this->getUser();

        return $this->render('accommodation/index.html.twig', ['requests' => $requests->findForRequester($user)]);
    }

    #[Route('/nouvelle', name: 'app_accommodation_new')]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(AccommodationRequestType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            /** @var array{category: string, description: string} $data */
            $data = $form->getData();
            /** @var User $user */
            $user = $this->getUser();
            $em->persist(new AccommodationRequest($user, $data['category'], $data['description']));
            $em->flush();
            // TODO: À implémenter par le développeur (PAS-014) — prévenir le référent handicap par e-mail (Mailer + Mailpit)
            $this->addFlash('success', 'Votre demande a été envoyée au référent handicap. Elle reste confidentielle.');

            return $this->redirectToRoute('app_accommodation');
        }

        return $this->render('accommodation/new.html.twig', ['form' => $form]);
    }

    #[Route('/a-traiter', name: 'app_accommodation_queue')]
    public function queue(AccommodationRequestRepository $requests): Response
    {
        if (!$this->isGranted('ROLE_REFERENT') && !$this->isGranted('ROLE_RH')) {
            throw $this->createAccessDeniedException();
        }

        return $this->render('accommodation/queue.html.twig', [
            'requests' => $requests->findByStatuses(['submitted', 'under_review', 'with_hr']),
        ]);
    }

    #[Route('/{id}', name: 'app_accommodation_show', requirements: ['id' => '\d+'])]
    public function show(AccommodationRequest $item): Response
    {
        $this->denyAccessUnlessGranted(AccommodationRequestVoter::VIEW, $item);
        $transitions = [];
        if ($this->isGranted(AccommodationRequestVoter::PROCESS, $item)) {
            foreach ($this->workflow->getEnabledTransitions($item) as $t) {
                $transitions[$t->getName()] = self::TRANSITION_LABELS[$t->getName()] ?? $t->getName();
            }
        }
        // TODO: À implémenter par le développeur (PAS-020) — historique des étapes et commentaires (motif obligatoire en cas de refus)

        return $this->render('accommodation/show.html.twig', ['item' => $item, 'transitions' => $transitions]);
    }

    #[Route('/{id}/etape/{transition}', name: 'app_accommodation_transition', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function transition(AccommodationRequest $item, string $transition, Request $request, EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted(AccommodationRequestVoter::PROCESS, $item);
        if (!$this->isCsrfTokenValid('transition'.$item->getId(), $request->request->getString('_token'))) {
            throw $this->createAccessDeniedException('Jeton de sécurité invalide.');
        }
        if (!$this->workflow->can($item, $transition)) {
            $this->addFlash('error', 'Cette étape n\'est pas possible pour cette demande.');
        } else {
            $this->workflow->apply($item, $transition);
            $em->flush();
            $this->addFlash('success', sprintf('Demande n° %d : %s.', $item->getId(), mb_strtolower($item->getStatusLabel())));
        }

        return $this->redirectToRoute('app_accommodation_show', ['id' => $item->getId()]);
    }
}
