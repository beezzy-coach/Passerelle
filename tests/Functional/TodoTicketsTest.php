<?php

namespace App\Tests\Functional;

/**
 * Tests des tickets pas encore réalisés : ils sont ignorés (markTestSkipped) jusqu'à ce que le ticket soit fait.
 * Quand vous prenez un ticket, retirez la ligne markTestSkipped et complétez le test.
 */
class TodoTicketsTest extends WebTestHelper
{
    public function testEveryPageStartsWithASkipLink(): void
    {
        self::markTestSkipped('PAS-001 : lien d\'évitement à implémenter');
    }

    public function testRoomFilterKeepsOnlyWheelchairAccessibleRooms(): void
    {
        self::markTestSkipped('PAS-012 : filtres d\'accessibilité des salles à implémenter');
        // $client = static::createClient(); $this->loginAs($client, 'karim.haddad');
        // $crawler = $client->request('GET', '/salles?wheelchairAccessible=1');
        // → aucune ligne ne doit afficher « Aucun équipement » ni une salle non accessible (Dune, Fougère, Iris…)
    }

    public function testBookingOnATakenSlotIsRefused(): void
    {
        self::markTestSkipped('PAS-013 : détection des chevauchements à implémenter');
    }
}
