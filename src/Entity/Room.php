<?php

namespace App\Entity;

use App\Repository\RoomRepository;
use Doctrine\ORM\Mapping as ORM;

/** Salle de réunion, avec ses critères d'accessibilité. */
#[ORM\Entity(repositoryClass: RoomRepository::class)]
class Room
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    private ?int $id = null;

    public function __construct(
        #[ORM\Column(length: 80)]
        private string $name,
        #[ORM\Column]
        private int $capacity,
        #[ORM\Column]
        private int $floor,
        /** Accessible en fauteuil roulant (ascenseur ou plain-pied, porte large). */
        #[ORM\Column]
        private bool $wheelchairAccessible = false,
        /** Boucle magnétique pour les personnes appareillées. */
        #[ORM\Column]
        private bool $hearingLoop = false,
        /** Bureau ou table réglable en hauteur. */
        #[ORM\Column]
        private bool $adjustableDesk = false,
        /** Visioconférence avec sous-titrage automatique. */
        #[ORM\Column]
        private bool $captionedVideo = false,
    ) {
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getCapacity(): int
    {
        return $this->capacity;
    }

    public function getFloor(): int
    {
        return $this->floor;
    }

    public function isWheelchairAccessible(): bool
    {
        return $this->wheelchairAccessible;
    }

    public function hasHearingLoop(): bool
    {
        return $this->hearingLoop;
    }

    public function hasAdjustableDesk(): bool
    {
        return $this->adjustableDesk;
    }

    public function hasCaptionedVideo(): bool
    {
        return $this->captionedVideo;
    }

    /** @return list<string> libellés des équipements, pour l'affichage */
    public function getAccessibilityFeatures(): array
    {
        return array_values(array_filter([
            $this->wheelchairAccessible ? 'Accessible en fauteuil' : null,
            $this->hearingLoop ? 'Boucle magnétique' : null,
            $this->adjustableDesk ? 'Table réglable en hauteur' : null,
            $this->captionedVideo ? 'Visio sous-titrée' : null,
        ]));
    }
}
