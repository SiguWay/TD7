<?php

namespace UPJV;

use DateInterval;
use DateTime;
use PHPUnit\Framework\TestCase;

final class MesDatesTest extends TestCase
{
    public function testDemainRetourneJson(): void
    {
        $mesDates = new MesDates();
        $resultat = $mesDates->demain();

        self::assertJson($resultat);
    }

    public function testDemainEstLaBonneDate(): void
    {
        $mesDates = new MesDates();
        $resultat = $mesDates->demain();

        $dateDemain = (new DateTime())->add(new DateInterval('P1D'))->format('d-m-Y');
        self::assertSame(['demain' => $dateDemain], json_decode($resultat, true));
    }
}
?>
