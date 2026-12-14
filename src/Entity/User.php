<?php

namespace App\Entity;

use App\Repository\UserRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;

/** Salarié : fiche d'annuaire, compte de connexion et préférences d'affichage. */
#[ORM\Entity(repositoryClass: UserRepository::class)]
#[ORM\Table(name: 'app_user')]
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    /** Préférences d'affichage par défaut (voir PreferencesController et templates/base.html.twig). */
    public const DEFAULT_PREFERENCES = [
        'contrast' => 'normal',   // normal | high
        'textSize' => 100,        // 100 | 125 | 150 (%)
        'reduceMotion' => false,
        'dyslexicFont' => false,  // PAS-004
    ];

    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 180, unique: true)]
    private string $email;

    /** @var list<string> */
    #[ORM\Column]
    private array $roles = [];

    #[ORM\Column]
    private string $password = '';

    #[ORM\Column(length: 80)]
    private string $firstName;

    #[ORM\Column(length: 80)]
    private string $lastName;

    #[ORM\Column(length: 120)]
    private string $jobTitle;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private Department $department;

    #[ORM\ManyToOne]
    private ?User $manager = null;

    #[ORM\Column(length: 30, nullable: true)]
    private ?string $phone = null;

    #[ORM\Column(length: 60, nullable: true)]
    private ?string $office = null;

    /** @var array<string, mixed> */
    #[ORM\Column]
    private array $preferences = self::DEFAULT_PREFERENCES;

    public function __construct(string $email, string $firstName, string $lastName, string $jobTitle, Department $department)
    {
        $this->email = $email;
        $this->firstName = $firstName;
        $this->lastName = $lastName;
        $this->jobTitle = $jobTitle;
        $this->department = $department;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getUserIdentifier(): string
    {
        return $this->email;
    }

    /** @return list<string> */
    public function getRoles(): array
    {
        return array_values(array_unique([...$this->roles, 'ROLE_USER']));
    }

    /** @param list<string> $roles */
    public function setRoles(array $roles): static
    {
        $this->roles = $roles;

        return $this;
    }

    public function getPassword(): string
    {
        return $this->password;
    }

    public function setPassword(string $password): static
    {
        $this->password = $password;

        return $this;
    }

    public function eraseCredentials(): void
    {
    }

    public function getFirstName(): string
    {
        return $this->firstName;
    }

    public function getLastName(): string
    {
        return $this->lastName;
    }

    public function getFullName(): string
    {
        return $this->firstName.' '.$this->lastName;
    }

    public function getJobTitle(): string
    {
        return $this->jobTitle;
    }

    public function getDepartment(): Department
    {
        return $this->department;
    }

    public function getManager(): ?User
    {
        return $this->manager;
    }

    public function setManager(?User $manager): static
    {
        $this->manager = $manager;

        return $this;
    }

    public function getPhone(): ?string
    {
        return $this->phone;
    }

    public function setPhone(?string $phone): static
    {
        $this->phone = $phone;

        return $this;
    }

    public function getOffice(): ?string
    {
        return $this->office;
    }

    public function setOffice(?string $office): static
    {
        $this->office = $office;

        return $this;
    }

    /** @return array<string, mixed> */
    public function getPreferences(): array
    {
        return array_merge(self::DEFAULT_PREFERENCES, $this->preferences);
    }

    /** @param array<string, mixed> $preferences */
    public function setPreferences(array $preferences): static
    {
        $this->preferences = array_merge(self::DEFAULT_PREFERENCES, $preferences);

        return $this;
    }
}
