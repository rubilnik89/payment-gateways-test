<?php

namespace App\Payments\Registry;

use App\Payments\Contracts\PaymentProviderInterface;
use InvalidArgumentException;

final class PaymentProviderRegistry
{
    /**
     * @param array<string, PaymentProviderInterface> $providers
     */
    public function __construct(
        private readonly array $providers,
    ) {
    }

    public function get(string $provider): PaymentProviderInterface
    {
        $provider = str_replace('-', '_', strtolower($provider));

        if (! isset($this->providers[$provider])) {
            throw new InvalidArgumentException("Payment provider [$provider] is not supported.");
        }

        return $this->providers[$provider];
    }
}
