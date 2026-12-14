<?php

namespace App\Entity;

use App\Repository\AccommodationRequestRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

/**
 * Demande d'aménagement de poste.
 *
 * ⚠️ Données de santé : seuls le demandeur, les référents handicap et les RH y ont accès
 * (voir AccommodationRequestVoter). Chiffrement et durée de conservation : PAS-030.
 * Le circuit (statuts et transitions) est défini dans config/packages/workflow.yaml.
 */
#[ORM\Entity(repositoryClass: AccommodationRequestRepository::class)]
class AccommodationRequest
{
    public const CATEGORIES = [
        'equipment' => 'Matériel (siège, écran, logiciel…)',
        'schedule' => 'Horaires ou télétravail',
        'workstation' => 'Poste ou bureau',
        'access' => 'Accès aux locaux',
        'other' => 'Autre',
    ];

    public const STATUS_LABELS = [
        'submitted' => 'Envoyée',
        'under_review' => 'En cours d\'étude par le référent',
        'with_hr' => 'Transmise aux RH',
        'refused' => 'Refusée',
        'implemented' => 'Aménagement en place',
    ];

    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 30)]
    private string $status = 'submitted';

    #[ORM\Column]
    private \DateTimeImmutable $createdAt;

    #[ORM\Column]
    private \DateTimeImmutable $updatedAt;

    public function __construct(
        #[ORM\ManyToOne]
        #[ORM\JoinColumn(nullable: false)]
        private User $requester,
        #[ORM\Column(length: 30)]
        private string $category,
        #[ORM\Column(type: Types::TEXT)]
        private string $description,
    ) {
        $this->createdAt = new \DateTimeImmutable();
        $this->updatedAt = $this->createdAt;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getRequester(): User
    {
        return $this->requester;
    }

    public function getCategory(): string
    {
        return $this->category;
    }

    public function getCategoryLabel(): string
    {
        return self::CATEGORIES[$this->category] ?? $this->category;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    /** Utilisé par le composant Workflow (marking store « method »). */
    public function getStatus(): string
    {
        return $this->status;
    }

    public function setStatus(string $status): void
    {
        $this->status = $status;
        $this->updatedAt = new \DateTimeImmutable();
    }

    public function getStatusLabel(): string
    {
        return self::STATUS_LABELS[$this->status] ?? $this->status;
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): \DateTimeImmutable
    {
        return $this->updatedAt;
    }
}
