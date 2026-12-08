<?php

namespace UPJV;

use DateTime;
use DateInterval;

class MesDates
{
    public function demain(): string
    {
        $demain = new DateTime();
        $demain->add(new DateInterval('P1D'));

        return json_encode(['demain' => $demain->format('d-m-Y')]);
    }
}
