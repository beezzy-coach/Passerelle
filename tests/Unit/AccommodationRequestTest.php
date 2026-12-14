<?php

namespace App\Tests\Unit;

use App\Entity\AccommodationRequest;
use App\Entity\Department;
use App\Entity\User;
use PHPUnit\Framework\TestCase;

class AccommodationRequestTest extends TestCase
{
    public function testNewRequestIsSubmittedWithReadableLabels(): void
    {
        $user = new User('a@passerelle.test', 'Ana', 'Test', 'Comptable', new Department('Comptabilité'));
        $request = new AccommodationRequest($user, 'equipment', 'Une plage braille pour les tableaux.');

        self::assertSame('submitted', $request->getStatus());
        self::assertSame('Envoyée', $request->getStatusLabel());
        self::assertSame('Matériel (siège, écran, logiciel…)', $request->getCategoryLabel());
    }

    public function testUserPreferencesAlwaysContainDefaults(): void
    {
        $user = new User('b@passerelle.test', 'Bob', 'Test', 'Dev', new Department('Technique'));
        $user->setPreferences(['contrast' => 'high']);

        self::assertSame('high', $user->getPreferences()['contrast']);
        self::assertSame(100, $user->getPreferences()['textSize']);
    }
}
