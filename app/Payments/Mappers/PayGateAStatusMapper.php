<?php

namespace App\Payments\Mappers;

use App\Payments\Enums\PaymentStatus;
use InvalidArgumentException;

final class PayGateAStatusMapper
{
    public function map(string $status): PaymentStatus
    {
        return match ($status) {
            'new' => PaymentStatus::Pending,
            'paid' => PaymentStatus::Success,
            'rejected' => PaymentStatus::Failed,
            default => throw new InvalidArgumentException("Unknown PayGateA status [$status]."),
        };
    }
}
