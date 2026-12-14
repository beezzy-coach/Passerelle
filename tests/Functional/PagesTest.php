<?php

namespace App\Tests\Functional;

use App\Entity\AccommodationRequest;
use App\Repository\AccommodationRequestRepository;

class PagesTest extends WebTestHelper
{
    public function testAnonymousVisitorIsSentToLogin(): void
    {
        $client = static::createClient();
        $client->request('GET', '/');
        self::assertResponseRedirects('/connexion');
    }

    public function testLoginFormHasLabelledFields(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/connexion');
        self::assertResponseIsSuccessful();
        self::assertCount(1, $crawler->filter('label[for=username]'));
        self::assertCount(1, $crawler->filter('label[for=password]'));
        self::assertSame('fr', $crawler->filter('html')->attr('lang'));
    }

    /** @return iterable<array{string}> */
    public static function mainPages(): iterable
    {
        yield ['/'];
        yield ['/annuaire'];
        yield ['/actualites'];
        yield ['/salles'];
        yield ['/amenagements'];
        yield ['/amenagements/nouvelle'];
        yield ['/preferences'];
    }

    #[\PHPUnit\Framework\Attributes\DataProvider('mainPages')]
    public function testMainPagesHaveExactlyOneH1(string $url): void
    {
        $client = static::createClient();
        $this->loginAs($client, 'nadia.benali');
        $crawler = $client->request('GET', $url);
        self::assertResponseIsSuccessful();
        self::assertCount(1, $crawler->filter('h1'), "Une page doit avoir un seul titre de niveau 1 : $url");
    }

    public function testDirectorySearchFiltersPeople(): void
    {
        $client = static::createClient();
        $this->loginAs($client, 'nadia.benali');
        $crawler = $client->request('GET', '/annuaire?q=Haddad');
        self::assertResponseIsSuccessful();
        self::assertStringContainsString('Karim Haddad', $crawler->filter('table')->text());
        self::assertCount(1, $crawler->filter('tbody tr'));
    }

    public function testAccommodationRequestIsHiddenFromOtherEmployees(): void
    {
        $client = static::createClient();
        /** @var AccommodationRequestRepository $repo */
        $repo = static::getContainer()->get(AccommodationRequestRepository::class);
        $nadiaRequest = $repo->createQueryBuilder('a')->join('a.requester', 'u')
            ->andWhere('u.email = :e')->setParameter('e', 'nadia.benali@passerelle.test')
            ->setMaxResults(1)->getQuery()->getOneOrNullResult();
        self::assertInstanceOf(AccommodationRequest::class, $nadiaRequest);

        $this->loginAs($client, 'karim.haddad');
        $client->request('GET', '/amenagements/'.$nadiaRequest->getId());
        self::assertResponseStatusCodeSame(403);
    }

    public function testReferentSeesTheQueue(): void
    {
        $client = static::createClient();
        $this->loginAs($client, 'sophie.leroy');
        $client->request('GET', '/amenagements/a-traiter');
        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('h1', 'à traiter');
    }

    public function testEmployeeCannotSeeTheQueue(): void
    {
        $client = static::createClient();
        $this->loginAs($client, 'tom.martin');
        $client->request('GET', '/amenagements/a-traiter');
        self::assertResponseStatusCodeSame(403);
    }
}
