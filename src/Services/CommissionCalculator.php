<?php

namespace OneDigi\Affiliate\Services;

use InvalidArgumentException;

class CommissionCalculator
{
    public function __construct(private readonly int $precision = 2)
    {
    }

    public function initialCommission(
        float $paidAmount,
        float $governmentFee,
        float $rankPercent,
        float $discountPercent = 0
    ): float {
        return $this->calculate(
            max(0, $paidAmount - $governmentFee),
            $rankPercent,
            $discountPercent
        );
    }

    public function additionalPaymentCommission(
        float $paidAmount,
        float $rankPercent,
        float $discountPercent = 0
    ): float {
        return $this->calculate(max(0, $paidAmount), $rankPercent, $discountPercent);
    }

    private function calculate(float $baseAmount, float $rankPercent, float $discountPercent): float
    {
        if ($rankPercent < 0 || $rankPercent > 100) {
            throw new InvalidArgumentException('Rank percent must be between 0 and 100.');
        }

        if ($discountPercent < 0 || $discountPercent >= 100) {
            throw new InvalidArgumentException('Discount percent must be greater than or equal to 0 and lower than 100.');
        }

        $rankRate = $rankPercent / 100;
        $discountRate = $discountPercent / 100;
        $commission = $baseAmount * ($rankRate - $discountRate) / (1 - $discountRate);

        return round(max(0, $commission), $this->precision);
    }
}
