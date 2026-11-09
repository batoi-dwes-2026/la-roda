<?php

namespace Tests\Unit\Services;

use App\Services\CalculadoraCostServei;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class CalculadoraCostServeiTest extends TestCase
{
    #[DataProvider('durationsAndCosts')]
    public function test_returns_cost_for_each_duration_band(int $duracio, int $cost): void
    {
        $calculadora = new CalculadoraCostServei;

        $this->assertSame($cost, $calculadora->calcular($duracio));
    }

    /** @return array<string, array{int, int}> */
    public static function durationsAndCosts(): array
    {
        return [
            'límit del primer tram' => [60, 1],
            'inici del segon tram' => [61, 2],
            'límit del segon tram' => [120, 2],
            'inici del tercer tram' => [121, 3],
            'duració màxima' => [240, 3],
        ];
    }
}
