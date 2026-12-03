<?php

namespace Tests\Unit;

use App\Services\BillingService;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class BillingCalculationTest extends TestCase
{
    /** Simulasi SDD Tabel 4: B_total = Rp545.000 */
    public function test_total_matches_sdd_simulation(): void
    {
        $lines = [
            ['quantity' => 3, 'unit_price' => 65000],   // Choco Stick
            ['quantity' => 2, 'unit_price' => 75000],   // Chunky Choco
            ['quantity' => 1, 'unit_price' => 200000],  // Hampers isi 3
        ];

        $this->assertSame(545000.0, BillingService::sumLines($lines));
    }

    public function test_subtotal_is_quantity_times_price(): void
    {
        $this->assertSame(195000.0, BillingService::subtotal(3, 65000));
    }

    public function test_quantity_below_one_is_rejected(): void
    {
        $this->expectException(InvalidArgumentException::class);
        BillingService::subtotal(0, 50000);
    }

    public function test_empty_lines_total_zero(): void
    {
        $this->assertSame(0.0, BillingService::sumLines([]));
    }
}
