<?php

namespace App\Services;

use App\Models\PricingRule;
use App\Models\ServiceType;
use Illuminate\Validation\ValidationException;

class PricingService
{
    /**
     * @return array{rule: PricingRule, base_fee: string, extra_fee: string, total_amount: string, currency_code: string}
     */
    public function quote(int $serviceTypeId, string|float $weightKg, ?int $originStateId, ?int $destinationStateId): array
    {
        $serviceType = ServiceType::query()
            ->whereKey($serviceTypeId)
            ->where('is_active', true)
            ->first();

        if (! $serviceType) {
            throw ValidationException::withMessages([
                'service_type_id' => 'نوع الخدمة غير متاح حالياً.',
            ]);
        }

        $numericWeight = (float) $weightKg;
        if (! is_finite($numericWeight) || $numericWeight <= 0) {
            throw ValidationException::withMessages([
                'declared_weight' => 'أدخل وزناً موجباً صالحاً للشحنة.',
            ]);
        }

        $weightGrams = (int) round($numericWeight * 1000, 0, PHP_ROUND_HALF_UP);
        if (
            $weightGrams < (int) round((float) $serviceType->min_weight_kg * 1000, 0, PHP_ROUND_HALF_UP)
            || ($serviceType->max_weight_kg !== null
                && $weightGrams > (int) round((float) $serviceType->max_weight_kg * 1000, 0, PHP_ROUND_HALF_UP))
        ) {
            throw ValidationException::withMessages([
                'declared_weight' => 'الوزن خارج الحدود المسموح بها لنوع الخدمة.',
            ]);
        }

        $rule = PricingRule::query()
            ->where('service_type_id', $serviceType->id)
            ->where('is_active', true)
            ->whereDate('effective_from', '<=', today())
            ->where(fn ($query) => $query->whereNull('effective_to')->orWhereDate('effective_to', '>=', today()))
            ->where('min_weight_kg', '<=', $weightGrams / 1000)
            ->where('max_weight_kg', '>=', $weightGrams / 1000)
            ->where(fn ($query) => $query->whereNull('origin_state_id')->orWhere('origin_state_id', $originStateId))
            ->where(fn ($query) => $query->whereNull('destination_state_id')->orWhere('destination_state_id', $destinationStateId))
            ->orderByRaw('(CASE WHEN origin_state_id IS NULL THEN 0 ELSE 1 END + CASE WHEN destination_state_id IS NULL THEN 0 ELSE 1 END) DESC')
            ->orderByDesc('effective_from')
            ->orderByDesc('id')
            ->first();

        if (! $rule) {
            throw ValidationException::withMessages([
                'pricing' => 'لا توجد قاعدة تسعير فعالة لهذه الخدمة والوزن والمسار. راجع مسؤول التسعير.',
            ]);
        }

        $minimumWeightGrams = (int) round((float) $rule->min_weight_kg * 1000, 0, PHP_ROUND_HALF_UP);
        $baseFeeCents = (int) round((float) $rule->base_fee * 100, 0, PHP_ROUND_HALF_UP);
        $extraRateCents = (int) round((float) $rule->fee_per_extra_kg * 100, 0, PHP_ROUND_HALF_UP);
        $excessWeightGrams = max(0, $weightGrams - $minimumWeightGrams);
        $extraFeeCents = (int) round($excessWeightGrams * $extraRateCents / 1000, 0, PHP_ROUND_HALF_UP);
        $totalCents = $baseFeeCents + $extraFeeCents;

        return [
            'rule' => $rule,
            'base_fee' => $this->formatCents($baseFeeCents),
            'extra_fee' => $this->formatCents($extraFeeCents),
            'total_amount' => $this->formatCents($totalCents),
            'currency_code' => $rule->currency_code,
        ];
    }

    private function formatCents(int $cents): string
    {
        return sprintf('%d.%02d', intdiv($cents, 100), $cents % 100);
    }
}
