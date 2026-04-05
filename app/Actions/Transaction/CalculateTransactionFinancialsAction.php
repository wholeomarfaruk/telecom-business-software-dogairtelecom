<?php

namespace App\Actions\Transaction;

use App\Models\Service;
use App\Models\Transaction;

class CalculateTransactionFinancialsAction
{
    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public function execute(array $data, ?Service $service = null): array
    {
        $amount = $this->decimal($data['amount'] ?? 0);

        $feeType = $this->nullableString($data['fee_type'] ?? $service?->fee_type);
        $feeRate = $this->nullableDecimal($data['fee_rate'] ?? $service?->fee_rate);
        $feeMode = $this->nullableString($data['fee_mode'] ?? null)
            ?: (($service?->fee_editable ?? false) ? Transaction::FEE_MODE_MANUAL : Transaction::FEE_MODE_AUTO);
        $baseFeeAmount = $this->resolveChargeAmount(
            type: $feeType,
            rate: $feeRate,
            baseAmount: $amount,
            manualAmount: $data['base_fee_amount'] ?? $data['fee_amount'] ?? null,
        );
        $feeAmount = $feeMode === Transaction::FEE_MODE_MANUAL
            ? $this->nullableDecimal($data['fee_amount'] ?? $baseFeeAmount)
            : $baseFeeAmount;
        $feeAmount = $feeAmount ?? 0.0;

        $collectableAmount = $this->nullableDecimal($data['collectable_amount'] ?? null);
        if ($collectableAmount === null) {
            $collectableAmount = round($amount + $feeAmount, 2);
        }

        $paidAmount = $this->nullableDecimal($data['paid_amount'] ?? null) ?? 0.0;
        $paymentStatus = $this->nullableString($data['payment_status'] ?? null);

        if ($paymentStatus === Transaction::PAYMENT_STATUS_PAID && $paidAmount <= 0) {
            $paidAmount = $collectableAmount;
        }

        $dueAmount = max(round($collectableAmount - $paidAmount, 2), 0);

        if ($paymentStatus !== Transaction::PAYMENT_STATUS_REFUNDED) {
            $paymentStatus = $this->resolvePaymentStatus($paidAmount, $dueAmount);
        }

        $commissionType = $this->nullableString($data['commission_type'] ?? $service?->commission_type);
        $commissionRate = $this->nullableDecimal($data['commission_rate'] ?? $service?->commission_rate);
        $commissionAmount = $this->resolveChargeAmount(
            type: $commissionType,
            rate: $commissionRate,
            baseAmount: $amount,
            manualAmount: $data['commission_amount'] ?? null,
        );

        $receiveMode = $this->nullableString($data['commission_receive_mode'] ?? $service?->commission_receive_mode);
        $status = $this->nullableString($data['status'] ?? null);
        $commissionStatus = $this->nullableString($data['commission_status'] ?? null);

        if ($commissionAmount === null || $commissionAmount <= 0) {
            $commissionAmount = null;
            $commissionStatus = Transaction::COMMISSION_STATUS_NOT_APPLICABLE;
        } elseif ($commissionStatus === null) {
            $commissionStatus = $this->resolveCommissionStatus(
                status: $status,
                receiveMode: $receiveMode,
                autoApply: (bool) ($data['auto_apply_commission'] ?? $service?->auto_apply_commission ?? false),
            );
        }

        return [
            'amount' => $amount,
            'fee_type' => $feeType,
            'fee_rate' => $feeRate,
            'base_fee_amount' => $baseFeeAmount,
            'fee_amount' => round($feeAmount, 2),
            'fee_mode' => $feeMode,
            'collectable_amount' => round($collectableAmount, 2),
            'paid_amount' => round($paidAmount, 2),
            'due_amount' => round($dueAmount, 2),
            'payment_status' => $paymentStatus,
            'commission_type' => $commissionType,
            'commission_rate' => $commissionRate,
            'commission_amount' => $commissionAmount !== null ? round($commissionAmount, 2) : null,
            'commission_status' => $commissionStatus,
        ];
    }

    private function resolveChargeAmount(?string $type, ?float $rate, float $baseAmount, mixed $manualAmount = null): ?float
    {
        if ($type === null && blank($manualAmount)) {
            return null;
        }

        return match ($type) {
            Transaction::FEE_TYPE_PERCENTAGE => $rate !== null ? round(($baseAmount * $rate) / 100, 2) : null,
            Transaction::FEE_TYPE_FLAT => $rate !== null ? round($rate, 2) : null,
            Transaction::FEE_TYPE_MANUAL, 'manual' => $this->nullableDecimal($manualAmount ?? $rate),
            default => $this->nullableDecimal($manualAmount ?? $rate),
        };
    }

    private function resolvePaymentStatus(float $paidAmount, float $dueAmount): string
    {
        if ($dueAmount <= 0) {
            return Transaction::PAYMENT_STATUS_PAID;
        }

        if ($paidAmount > 0) {
            return Transaction::PAYMENT_STATUS_PARTIAL;
        }

        return Transaction::PAYMENT_STATUS_UNPAID;
    }

    private function resolveCommissionStatus(?string $status, ?string $receiveMode, bool $autoApply): string
    {
        if ($status === Transaction::STATUS_SUCCESS && ($autoApply || $receiveMode === Transaction::COMMISSION_RECEIVE_MODE_INLINE)) {
            return Transaction::COMMISSION_STATUS_RECEIVED;
        }

        return Transaction::COMMISSION_STATUS_PENDING;
    }

    private function decimal(mixed $value): float
    {
        return round((float) ($value ?? 0), 2);
    }

    private function nullableDecimal(mixed $value): ?float
    {
        if ($value === null || $value === '') {
            return null;
        }

        return round((float) $value, 4);
    }

    private function nullableString(mixed $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $value = trim((string) $value);

        return $value === '' ? null : $value;
    }
}
