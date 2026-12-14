<?php

namespace App\Command;

use App\Entity\AccommodationRequest;
use App\Entity\Booking;
use App\Entity\Department;
use App\Entity\News;
use App\Entity\Room;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

/**
 * Données de démonstration : une entreprise fictive de 120 salariés.
 * Ne fait rien si la base contient déjà des utilisateurs (sauf avec --force sur une base vide).
 * Les comptes de démo ont tous le mot de passe « demo » (voir README).
 */
#[AsCommand(name: 'app:demo:seed', description: 'Remplit la base avec l\'entreprise de démonstration')]
class SeedDemoCommand extends Command
{
    public const DEMO_PASSWORD = 'demo';

    /** Comptes de démo : les personas du cahier des charges. */
    private const PERSONAS = [
        ['nadia.benali', 'Nadia', 'Benali', 'Comptable', 'Comptabilité', []],
        ['tom.martin', 'Tom', 'Martin', 'Technicien de maintenance', 'Technique', []],
        ['karim.haddad', 'Karim', 'Haddad', 'Commercial grands comptes', 'Commercial', []],
        ['sophie.leroy', 'Sophie', 'Leroy', 'Référente handicap', 'Ressources humaines', ['ROLE_REFERENT']],
        ['marc.dubois', 'Marc', 'Dubois', 'Responsable RH', 'Ressources humaines', ['ROLE_ADMIN']],
    ];

    private const DEPARTMENTS = ['Direction', 'Comptabilité', 'Commercial', 'Technique', 'Ressources humaines', 'Communication'];
    private const FIRST_NAMES = ['Camille', 'Léa', 'Hugo', 'Inès', 'Lucas', 'Chloé', 'Nathan', 'Manon', 'Yanis', 'Sarah', 'Louis', 'Emma', 'Adam', 'Jade', 'Gabriel', 'Lina', 'Raphaël', 'Zoé', 'Arthur', 'Alice', 'Mohamed', 'Julie', 'Théo', 'Anaïs'];
    private const LAST_NAMES = ['Bernard', 'Petit', 'Durand', 'Moreau', 'Laurent', 'Simon', 'Michel', 'Lefebvre', 'Garcia', 'Roux', 'Fournier', 'Girard', 'Bonnet', 'Mercier', 'Blanc', 'Guerin', 'Faure', 'Rousseau', 'Nguyen', 'Diallo', 'Mendes', 'Chevalier', 'Perrin', 'Morel'];
    private const JOBS = [
        'Direction' => ['Directrice générale', 'Assistant de direction', 'Contrôleur de gestion'],
        'Comptabilité' => ['Comptable', 'Chargée de paie', 'Assistant comptable'],
        'Commercial' => ['Commerciale terrain', 'Chargé de clientèle', 'Responsable des ventes'],
        'Technique' => ['Technicienne support', 'Développeur', 'Responsable des locaux', 'Technicien de maintenance'],
        'Ressources humaines' => ['Chargée de recrutement', 'Gestionnaire formation'],
        'Communication' => ['Chargée de communication', 'Graphiste', 'Rédacteur web'],
    ];
    private const ROOMS = [
        // nom, capacité, étage, fauteuil, boucle, table réglable, visio sous-titrée
        ['Agora', 30, 0, true, true, true, true], ['Bambou', 6, 0, true, false, true, false],
        ['Cèdre', 8, 1, true, true, false, true], ['Dune', 4, 1, false, false, false, false],
        ['Écume', 12, 1, true, false, false, true], ['Fougère', 6, 2, false, true, false, false],
        ['Galet', 4, 2, true, false, true, false], ['Houle', 10, 2, true, true, true, true],
        ['Iris', 2, 2, false, false, false, false], ['Jonc', 6, 3, true, false, false, false],
        ['Kaolin', 8, 3, false, false, true, true], ['Lagune', 16, 3, true, true, false, true],
        ['Mousse', 4, 4, false, false, false, false], ['Nacre', 6, 4, true, false, true, false],
        ['Oasis', 20, 4, true, true, true, true],
    ];
    private const NEWS = [
        'Nouvelle salle Agora : boucle magnétique et visio sous-titrée',
        'Le restaurant d\'entreprise affiche désormais ses menus en gros caractères',
        'Formation « Écrire un document accessible » : inscriptions ouvertes',
        'Semaine de la qualité de vie au travail : le programme',
        'Résultats du deuxième trimestre',
        'Bienvenue aux nouveaux arrivants de septembre',
        'Travaux de l\'ascenseur B du 12 au 16 : itinéraire de remplacement',
        'Le télétravail passe à trois jours par semaine pour les volontaires',
        'Atelier découverte de la langue des signes française',
        'Nouvelle procédure de note de frais',
    ];

    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly UserPasswordHasherInterface $hasher,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->addOption('employees', null, InputOption::VALUE_REQUIRED, 'Nombre de salariés', '120');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        if ($this->em->getRepository(User::class)->count([]) > 0) {
            $io->note('La base contient déjà des utilisateurs : rien à faire.');

            return Command::SUCCESS;
        }
        mt_srand(42); // données identiques à chaque installation

        $departments = [];
        foreach (self::DEPARTMENTS as $name) {
            $this->em->persist($departments[$name] = new Department($name));
        }

        // Un seul hachage pour tous les comptes : le seed reste rapide.
        $probe = new User('probe@passerelle.test', 'x', 'x', 'x', $departments['Direction']);
        $hash = $this->hasher->hashPassword($probe, self::DEMO_PASSWORD);

        $people = [];
        foreach (self::PERSONAS as [$login, $first, $last, $job, $dept, $roles]) {
            $u = (new User("$login@passerelle.test", $first, $last, $job, $departments[$dept]))->setRoles($roles)->setPassword($hash)
                ->setPhone(sprintf('01 84 25 %02d %02d', mt_rand(10, 99), mt_rand(10, 99)))->setOffice('Bureau '.mt_rand(1, 4).'.'.mt_rand(10, 40));
            $this->em->persist($u);
            $people[] = $u;
        }
        $total = max(count(self::PERSONAS), (int) $input->getOption('employees'));
        for ($i = count($people); $i < $total; ++$i) {
            $dept = self::DEPARTMENTS[$i % count(self::DEPARTMENTS)];
            $first = self::FIRST_NAMES[$i % count(self::FIRST_NAMES)];
            $last = self::LAST_NAMES[intdiv($i, count(self::FIRST_NAMES)) % count(self::LAST_NAMES)];
            $email = $this->slug("$first.$last").".$i@passerelle.test";
            $jobs = self::JOBS[$dept];
            $u = (new User($email, $first, $last, $jobs[$i % count($jobs)], $departments[$dept]))->setPassword($hash)
                ->setPhone(sprintf('01 84 25 %02d %02d', mt_rand(10, 99), mt_rand(10, 99)))->setOffice('Bureau '.mt_rand(1, 4).'.'.mt_rand(10, 40));
            $this->em->persist($u);
            $people[] = $u;
        }
        // Hiérarchie simple : le premier salarié de chaque service encadre les suivants
        $heads = [];
        foreach ($people as $p) {
            $d = $p->getDepartment()->getName();
            if (!isset($heads[$d])) {
                $heads[$d] = $p;
            } else {
                $p->setManager($heads[$d]);
            }
        }

        $rooms = [];
        foreach (self::ROOMS as [$name, $cap, $floor, $wc, $loop, $desk, $visio]) {
            $this->em->persist($rooms[] = new Room($name, $cap, $floor, $wc, $loop, $desk, $visio));
        }

        $marc = $people[4];
        for ($i = 0; $i < 40; ++$i) {
            $title = self::NEWS[$i % count(self::NEWS)].($i >= count(self::NEWS) ? ' ('.(intdiv($i, count(self::NEWS)) + 1).')' : '');
            $n = new News($title, $this->body($title), $marc, new \DateTimeImmutable(sprintf('-%d days 9:00', $i * 3)));
            if (0 === $i % 4) {
                $n->setEasyReadSummary('Une information importante pour tous les salariés. Lisez la suite pour savoir ce qui change pour vous.');
            }
            $this->em->persist($n);
        }

        for ($i = 0; $i < 24; ++$i) {
            $start = new \DateTimeImmutable(sprintf('+%d days %d:00', intdiv($i, 3), 9 + ($i % 3) * 3));
            $this->em->persist(new Booking($rooms[$i % count($rooms)], $people[$i % 10], $start, $start->modify('+1 hour 30 minutes'), 'Réunion d\'équipe'));
        }

        $requests = [
            [$people[0], 'equipment', 'J\'utilise un lecteur d\'écran. J\'aurais besoin d\'une plage braille pour vérifier les tableaux de chiffres plus vite.', 'under_review'],
            [$people[1], 'equipment', 'Un logiciel de lecture à voix haute m\'aiderait pour les procédures techniques longues.', 'submitted'],
            [$people[2], 'access', 'J\'ai besoin d\'une place de parking réservée proche de l\'entrée, accessible en fauteuil.', 'with_hr'],
            [$people[7], 'schedule', 'Des horaires décalés (10 h – 18 h) me permettraient d\'éviter les transports bondés.', 'implemented'],
            [$people[12], 'workstation', 'Un bureau réglable en hauteur pour alterner assis et debout.', 'submitted'],
        ];
        foreach ($requests as [$who, $cat, $text, $status]) {
            $r = new AccommodationRequest($who, $cat, $text);
            $r->setStatus($status);
            $this->em->persist($r);
        }

        $this->em->flush();
        $io->success(sprintf('%d salariés, %d salles, 40 actualités et %d demandes créés. Mot de passe des comptes : « %s ».', count($people), count($rooms), count($requests), self::DEMO_PASSWORD));

        return Command::SUCCESS;
    }

    private function slug(string $s): string
    {
        $t = transliterator_transliterate('Any-Latin; Latin-ASCII; Lower()', $s);

        return preg_replace('/[^a-z.]/', '', false === $t ? strtolower($s) : $t) ?? $s;
    }

    private function body(string $title): string
    {
        return "$title.\n\nCette actualité de démonstration présente une information interne. Le texte est volontairement simple : "
            ."des phrases courtes, un vocabulaire courant et une idée par paragraphe.\n\n"
            ."Pour toute question, contactez le service Communication ou écrivez dans l'espace d'échange de votre équipe.";
    }
}
