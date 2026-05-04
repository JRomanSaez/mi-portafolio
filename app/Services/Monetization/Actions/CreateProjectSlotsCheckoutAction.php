<?php

namespace App\Services\Monetization\Actions;

use App\Models\ProjectPayment;
use App\Models\User;
use App\Services\Payments\Dto\CheckoutSessionData;
use App\Services\Payments\PaymentGatewayInterface;
use InvalidArgumentException;

class CreateProjectSlotsCheckoutAction
{
    public function __construct(
        private readonly PaymentGatewayInterface $paymentGateway,
    ) {}

    public function handle(User $user, string $productCode): CheckoutSessionData
    {
        $product = config("monetization.fake_payments.project_slot_packs.{$productCode}");

        if ($product === null) {
            throw new InvalidArgumentException("Unknown project slot pack [{$productCode}].");
        }

        $checkout = $this->paymentGateway->createProjectSlotsCheckout($user, $productCode, $product);

        ProjectPayment::create([
            'user_id' => $user->id,
            'provider' => $checkout->provider,
            'provider_payment_id' => $checkout->providerPaymentId,
            'status' => 'pending',
            'type' => 'one_time',
            'product_code' => $productCode,
            'project_slots' => $product['project_slots'],
            'amount_cents' => $product['amount_cents'],
            'currency' => config('monetization.fake_payments.currency'),
            'metadata' => [
                'product_name' => $product['name'],
                'webhook_payload' => $checkout->webhookPayload,
            ],
        ]);

        return $checkout;
    }
}
