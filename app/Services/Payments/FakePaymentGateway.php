<?php

namespace App\Services\Payments;

use App\Models\User;
use App\Services\Payments\Dto\CheckoutSessionData;
use Illuminate\Support\Str;

class FakePaymentGateway implements PaymentGatewayInterface
{
    public function createProjectSlotsCheckout(User $user, string $productCode, array $product): CheckoutSessionData
    {
        $providerPaymentId = 'fake_' . Str::uuid()->toString();

        return new CheckoutSessionData(
            provider: 'fake',
            providerPaymentId: $providerPaymentId,
            checkoutUrl: url("/api/billing/fake/checkout/{$providerPaymentId}/complete"),
            webhookPayload: [
                'id' => 'evt_' . Str::uuid()->toString(),
                'type' => 'payment.succeeded',
                'provider' => 'fake',
                'payment' => [
                    'provider_payment_id' => $providerPaymentId,
                    'user_id' => $user->id,
                    'type' => 'one_time',
                    'product_code' => $productCode,
                    'project_slots' => $product['project_slots'],
                    'amount_cents' => $product['amount_cents'],
                    'currency' => config('monetization.fake_payments.currency'),
                ],
            ],
        );
    }
}
