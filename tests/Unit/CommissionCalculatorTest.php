<?php

namespace OneDigi\Affiliate\Tests\Unit;

use InvalidArgumentException;
use OneDigi\Affiliate\Services\CommissionCalculator;
use PHPUnit\Framework\TestCase;

class CommissionCalculatorTest extends TestCase
{
    public function test_it_calculates_initial_and_additional_payment_commission(): void
    {
        $calculator = new CommissionCalculator(2);

        $this->assertSame(4.21, $calculator->initialCommission(100, 20, 10, 5));
        $this->assertSame(5.26, $calculator->additionalPaymentCommission(100, 10, 5));
        $this->assertSame(8.0, $calculator->initialCommission(100, 20, 10));
    }

    public function test_it_rejects_an_invalid_discount_rate(): void
    {
        $this->expectException(InvalidArgumentException::class);

        (new CommissionCalculator())->initialCommission(100, 0, 10, 100);
    }
}
