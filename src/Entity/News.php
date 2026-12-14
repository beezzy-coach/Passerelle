<?php

namespace App\Entity;

use App\Repository\NewsRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

/** Actualité interne. */
#[ORM\Entity(repositoryClass: NewsRepository::class)]
class News
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    private ?int $id = null;

    /** Résumé en « facile à lire et à comprendre » (FALC), facultatif pour l'instant (PAS-009). */
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $easyReadSummary = null;

    public function __construct(
        #[ORM\Column(length: 200)]
        private string $title,
        #[ORM\Column(type: Types::TEXT)]
        private string $body,
        #[ORM\ManyToOne]
        #[ORM\JoinColumn(nullable: false)]
        private User $author,
        #[ORM\Column]
        private \DateTimeImmutable $publishedAt,
    ) {
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getBody(): string
    {
        return $this->body;
    }

    public function getAuthor(): User
    {
        return $this->author;
    }

    public function getPublishedAt(): \DateTimeImmutable
    {
        return $this->publishedAt;
    }

    public function getEasyReadSummary(): ?string
    {
        return $this->easyReadSummary;
    }

    public function setEasyReadSummary(?string $summary): static
    {
        $this->easyReadSummary = $summary;

        return $this;
    }
}
