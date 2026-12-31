<?php

namespace Tests\Unit;

use App\Support\Money;
use PHPUnit\Framework\TestCase;

class MoneyHelperTest extends TestCase
{
    public function test_it_formats_indonesian_rupiah_consistently(): void
    {
        $this->assertSame('Rp 1.200.000', Money::format(1200000));
        $this->assertSame('Rp 1.200.000', Money::format('1200000.00'));
        $this->assertSame('Rp 0', Money::format(0));
    }

    public function test_it_parses_decimal_price_without_multiplying_by_100(): void
    {
        $this->assertSame(1200000.0, Money::parse('1200000.00'));
        $this->assertSame(1200000.0, Money::parse('Rp 1.200.000'));
        $this->assertSame(1200000.5, Money::parse('Rp 1.200.000,50'));
        $this->assertSame(47999.0, Money::parse('47999'));
        $this->assertNull(Money::parse(''));
    }
}
