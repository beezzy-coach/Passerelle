<?php

namespace App\Tests\Functional;

use App\Entity\User;
use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

/**
 * Les tests fonctionnels utilisent la base de démo SQLite (var/test.db), créée par :
 *   php bin/console doctrine:schema:update --force --complete --env=test
 *   php bin/console app:demo:seed --env=test
 */
abstract class WebTestHelper extends WebTestCase
{
    protected function loginAs(KernelBrowser $client, string $login): User
    {
        /** @var UserRepository $users */
        $users = static::getContainer()->get(UserRepository::class);
        $user = $users->findOneBy(['email' => $login.'@passerelle.test']);
        self::assertNotNull($user, "Compte de démo $login introuvable : avez-vous lancé app:demo:seed --env=test ?");
        $client->loginUser($user);

        return $user;
    }
}
