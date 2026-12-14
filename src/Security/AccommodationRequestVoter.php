<?php

namespace App\Security;

use App\Entity\AccommodationRequest;
use App\Entity\User;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Vote;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

/**
 * Qui peut voir une demande d'aménagement et la faire avancer.
 *
 * Règle R-02 : une demande contient des données de santé. Seuls le demandeur,
 * les référents handicap et les RH y ont accès — jamais le manager.
 *
 * @extends Voter<string, AccommodationRequest>
 */
class AccommodationRequestVoter extends Voter
{
    public const VIEW = 'ACCOMMODATION_VIEW';
    public const PROCESS = 'ACCOMMODATION_PROCESS';

    public function __construct(private readonly Security $security)
    {
    }

    protected function supports(string $attribute, mixed $subject): bool
    {
        return \in_array($attribute, [self::VIEW, self::PROCESS], true) && $subject instanceof AccommodationRequest;
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token, ?Vote $vote = null): bool
    {
        $user = $token->getUser();
        if (!$user instanceof User) {
            return false;
        }
        $isStaff = $this->security->isGranted('ROLE_REFERENT') || $this->security->isGranted('ROLE_RH');

        return match ($attribute) {
            self::VIEW => $isStaff || $subject->getRequester() === $user,
            self::PROCESS => $isStaff,
            default => false,
        };
        // TODO: À implémenter par le développeur (PAS-034) — journaliser chaque consultation par le référent ou les RH
    }
}
