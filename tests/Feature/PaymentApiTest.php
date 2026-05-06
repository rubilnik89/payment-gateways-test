<?php

namespace Tests\Feature;

use App\Models\Payment;
use App\Payments\Enums\PaymentStatus;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_creates_paygate_a_payment(): void
    {
        $response = $this->postJson('/api/payments', [
            'provider' => 'paygate_a',
            'amount' => '100.00',
            'currency' => 'USD',
            'order_id' => 'ORD-TEST-1',
            'description' => 'Test payment',
        ]);

        $response
            ->assertCreated()
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'provider',
                    'external_id',
                    'status',
                    'payment_url',
                ],
            ]);

        $this->assertDatabaseHas('payments', [
            'provider' => 'paygate_a',
            'order_id' => 'ORD-TEST-1',
            'status' => PaymentStatus::Pending->value,
        ]);
    }

    public function test_it_handles_paygate_a_callback(): void
    {
        $payment = Payment::query()->create([
            'provider' => 'paygate_a',
            'external_id' => 'a-123456',
            'order_id' => 'ORD-CALLBACK-1',
            'amount' => '100.00',
            'currency' => 'USD',
            'status' => PaymentStatus::Pending,
        ]);

        $response = $this->postJson('/api/callbacks/paygate-a', [
            'payment_id' => 'a-123456',
            'merchant_order_id' => 'ORD-CALLBACK-1',
            'status' => 'paid',
        ]);

        $response
            ->assertOk()
            ->assertJsonPath('data.status', 'success');

        $payment->refresh();

        $this->assertEquals(
            PaymentStatus::Success,
            $payment->status,
        );
    }
}
