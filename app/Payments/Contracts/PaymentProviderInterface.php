<?php

namespace App\Payments\Contracts;

use App\Payments\DTO\CreatePaymentData;
use App\Payments\DTO\CreatedPaymentData;
use App\Payments\DTO\PaymentCallbackData;

interface PaymentProviderInterface
{
    public function createPayment(CreatePaymentData $data): CreatedPaymentData;

    public function handleCallback(array $payload): PaymentCallbackData;
}
