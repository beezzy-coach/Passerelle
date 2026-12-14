<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\PreferencesType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/** Préférences d'affichage : appliquées sur toutes les pages via des classes CSS sur <html>. */
class PreferencesController extends AbstractController
{
    #[Route('/preferences', name: 'app_preferences')]
    public function edit(Request $request, EntityManagerInterface $em): Response
    {
        /** @var User $user */
        $user = $this->getUser();
        $form = $this->createForm(PreferencesType::class, $user->getPreferences());
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            /** @var array<string, mixed> $prefs */
            $prefs = $form->getData();
            $user->setPreferences($prefs);
            $em->flush();
            $this->addFlash('success', 'Vos préférences d\'affichage sont enregistrées.');

            return $this->redirectToRoute('app_preferences');
        }

        return $this->render('preferences/edit.html.twig', ['form' => $form]);
    }
}
