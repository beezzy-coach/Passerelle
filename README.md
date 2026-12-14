# ♿ Passerelle

> **L'intranet que tout le monde peut utiliser** : salariés aveugles ou malvoyants, sourds ou malentendants, avec un handicap moteur, des troubles « dys » ou cognitifs. Annuaire, actualités, réservation de salles, demandes d'aménagement de poste et préférences d'affichage : chaque écran respecte le référentiel d'accessibilité RGAA, et l'accessibilité est vérifiée automatiquement à chaque Pull Request.

**Passerelle est un projet open source** développé ticket après ticket, avec une revue de code systématique.

Le squelette fonctionne déjà de bout en bout (connexion → annuaire, actualités, salles, demandes d'aménagement → base PostgreSQL). Les fonctionnalités manquantes sont marquées dans le code par :

```php
// TODO: À implémenter par le développeur (PAS-0XX)
```

… et chaque `PAS-0XX` correspond à une User Story détaillée dans le [backlog du wiki](https://github.com/beezzy-coach/Passerelle/wiki/Backlog) et à une **issue GitHub** suivie sur le **kanban du projet**.

---

## 🧱 Stack

| Couche | Techno |
|---|---|
| Backend | PHP 8.4, Symfony 8.2 (Security, Workflow, Form, Validator) |
| Données | Doctrine ORM 3, PostgreSQL 16 (SQLite pour les tests) |
| Interface | Twig, HTML sémantique, une seule feuille CSS, sans framework JavaScript |
| Qualité | PHPUnit, PHPStan, audit d'accessibilité axe-core + Playwright dans la CI |
| Infra locale | Docker Compose (FrankenPHP, PostgreSQL, Mailpit, Adminer) |

## 👀 Démo en ligne

Une copie figée de l'intranet, avec les données fictives, est publiée à chaque mise à jour : **https://beezzy-coach.github.io/Passerelle/**. La connexion et les formulaires y sont désactivés ; pour tout essayer, lancez Passerelle en local.

## 🚀 Démarrage rapide

**Prérequis :** [Docker Desktop](https://www.docker.com/products/docker-desktop/) et Git. C'est tout.

```bash
git clone https://github.com/beezzy-coach/Passerelle.git
cd Passerelle
docker compose up --build
```

> ⏳ Le premier démarrage installe les dépendances Composer et crée l'entreprise de démo (1 à 2 minutes).

| Service | URL |
|---|---|
| 🖥️ Intranet | http://localhost:8000 |
| 📬 Mailpit (e-mails envoyés) | http://localhost:8025 |
| 🗄️ Adminer (UI SQL) | http://localhost:8080 — système *PostgreSQL*, serveur `db`, utilisateur / mot de passe / base `passerelle` |

### Comptes de démonstration

Mot de passe pour tous : **`demo`**

| Compte | Persona | Rôle |
|---|---|---|
| `nadia.benali@passerelle.test` | Comptable, utilise un lecteur d'écran | Salariée |
| `tom.martin@passerelle.test` | Technicien, dyslexique | Salarié |
| `karim.haddad@passerelle.test` | Commercial, se déplace en fauteuil | Salarié |
| `sophie.leroy@passerelle.test` | Référente handicap | Traite les demandes d'aménagement |
| `marc.dubois@passerelle.test` | Responsable RH | Administrateur |

L'entreprise fictive compte 120 salariés répartis dans 6 services, 15 salles, 40 actualités et 5 demandes d'aménagement.

### Commandes utiles

```bash
docker compose exec php vendor/bin/phpunit             # tests
docker compose exec php vendor/bin/phpstan analyse     # analyse statique
docker compose exec php bin/console debug:router       # toutes les routes
docker compose down -v                                 # tout arrêter ET effacer la base
```

Tester l'accessibilité en local (Node 20) :

```bash
cd tests/a11y
npm install && npx playwright install chromium
BASE_URL=http://localhost:8000 npm test
```

### Tester comme vos utilisateurs

Avant chaque Pull Request qui touche l'interface : **débranchez la souris** et parcourez votre écran au clavier, puis écoutez-le avec un lecteur d'écran gratuit ([NVDA](https://www.nvaccess.org/) sous Windows, VoiceOver intégré à macOS, Orca sous Linux). Le guide est dans le wiki.

## 📚 Documentation

Toute la documentation du projet vit dans le **[wiki](https://github.com/beezzy-coach/Passerelle/wiki)**. Chaque membre de l'équipe peut la compléter et la corriger directement (règles dans [CONTRIBUTING.md](CONTRIBUTING.md#documentation-wiki)).

| Page du wiki | Contenu |
|---|---|
| [Cahier des charges](https://github.com/beezzy-coach/Passerelle/wiki/Cahier-des-charges) | Personas, règles métier, périmètre, glossaire |
| [Accessibilité](https://github.com/beezzy-coach/Passerelle/wiki/Accessibilit%C3%A9) | RGAA, tests au clavier et au lecteur d'écran — **à lire avant tout ticket d'interface** |
| [Architecture technique](https://github.com/beezzy-coach/Passerelle/wiki/Architecture) | Modèle de données, routes, droits, configuration |
| [Maquettes](https://github.com/beezzy-coach/Passerelle/wiki/Maquettes) | Description des écrans à maquetter |
| [Backlog](https://github.com/beezzy-coach/Passerelle/wiki/Backlog) | User Stories classées par difficulté |
| [Contribuer](CONTRIBUTING.md) | Prendre un ticket, workflow Git, revue de code, documentation |

## ✅ Avancement

L'état des fonctionnalités est tenu à jour sur la [page d'accueil du wiki](https://github.com/beezzy-coach/Passerelle/wiki), et le détail ticket par ticket dans les [issues](https://github.com/beezzy-coach/Passerelle/issues).

## 💬 Communication

L'équipe échange dans **[Discussions](https://github.com/beezzy-coach/Passerelle/discussions)** (annonces, questions techniques, entraide, idées). Les règles d'usage sont dans [CONTRIBUTING.md](CONTRIBUTING.md).

## 🤝 Contribuer

Lisez [CONTRIBUTING.md](CONTRIBUTING.md), choisissez un ticket 🟢 dans la colonne **À faire** du kanban et lancez-vous !

## 📄 Licence

Code sous licence MIT.
