<?php

namespace UPJV;

use DateInterval;
use DateTime;
use PHPUnit\Framework\TestCase;

final class MesDatesTest extends TestCase
{
    public function testdemain(): void
    {
        $mesDates = new MesDates();
        $resultat = $mesDates->demain();

        self::assertJson($resultat);

        $dateDemain = (new DateTime())->add(new DateInterval('P1D'))->format('d-m-Y');
        self::assertSame(['demain' => $dateDemain], json_decode($resultat, true));
    }
}
