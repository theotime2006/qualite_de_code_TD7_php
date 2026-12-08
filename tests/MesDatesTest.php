<?php

declare(strict_types=1);

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use UPJV\MesDates;

require_once __DIR__ . '/../src/MesDates.php';

#[CoversClass(MesDates::class)]
final class MesDatesTest extends TestCase
{
    public function testDemainParDefaut(): void
    {
        $objDate = new MesDates();
        $resultat = $objDate->demain();

        $this->assertJson($resultat);

        $donnees = json_decode($resultat, true);
        $dateAttendue = (new DateTimeImmutable('tomorrow', new DateTimeZone('Europe/Paris')))->format('d-m-Y');

        $this->assertSame(['demain' => $dateAttendue], $donnees);
    }

    public function testDemainAvecDateFixe(): void
    {
        $dateRef = new DateTimeImmutable('2026-12-31', new DateTimeZone('Europe/Paris'));
        $objDate = new MesDates($dateRef);
        $resultat = $objDate->demain();

        $this->assertJson($resultat);
        $this->assertSame(['demain' => '01-01-2027'], json_decode($resultat, true));
    }
}