<?php

namespace App\Payments\Mappers;

use App\Payments\Enums\PaymentStatus;
use InvalidArgumentException;

final class PayGateBStatusMapper
{
    public function map(string $status): PaymentStatus
    {
        return match ($status) {
            'created' => PaymentStatus::Pending,
            'success' => PaymentStatus::Success,
            'error' => PaymentStatus::Failed,
            default => throw new InvalidArgumentException("Unknown PayGateB status [$status]."),
        };
    }
}
