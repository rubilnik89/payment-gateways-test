<?php

namespace App\Providers;

use App\Payments\Providers\PayGateA\PayGateAProvider;
use App\Payments\Providers\PayGateB\PayGateBProvider;
use App\Payments\Registry\PaymentProviderRegistry;
use Illuminate\Support\ServiceProvider;

class PaymentServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->singleton(PaymentProviderRegistry::class, function ($app) {
            return new PaymentProviderRegistry([
                'paygate_a' => $app->make(PayGateAProvider::class),
                'paygate_b' => $app->make(PayGateBProvider::class),
            ]);
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
