<?php

use PHPUnit\Framework\TestCase;

final class ValidateurTest extends TestCase
{
    public function testCheckRetourneFalseSiTropCourt(): void
    {
        $validateur = new Validateur();
        self::assertFalse($validateur->check('a'));
    }

    public function testCheckRetourneTrueSiAssezLong(): void
    {
        $validateur = new Validateur();
        self::assertTrue($validateur->check('ab'));
    }
}
