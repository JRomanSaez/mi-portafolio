<?php

namespace App\Services\Monetization\Actions;

use App\Models\ProjectPayment;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class HandlePaymentWebhookAction
{
    public function __construct(
        private readonly GrantProjectQuotaAction $grantProjectQuota,
    ) {}

    public function handle(array $payload): ProjectPayment
    {
        if (($payload['type'] ?? null) !== 'payment.succeeded') {
            throw ValidationException::withMessages([
                'type' => 'Unsupported payment webhook type.',
            ]);
        }

        $paymentData = $payload['payment'] ?? [];

        return DB::transaction(function () use ($payload, $paymentData) {
            $payment = ProjectPayment::where('provider', $payload['provider'] ?? 'fake')
                ->where('provider_payment_id', $paymentData['provider_payment_id'] ?? null)
                ->lockForUpdate()
                ->firstOrFail();

            if ($payment->status === 'paid') {
                return $payment;
            }

            $user = User::findOrFail($paymentData['user_id'] ?? $payment->user_id);

            $payment->update([
                'status' => 'paid',
                'paid_at' => now(),
                'metadata' => array_merge($payment->metadata ?? [], [
                    'last_webhook_event_id' => $payload['id'] ?? null,
                    'confirmed_payload' => $payload,
                ]),
            ]);

            $this->grantProjectQuota->handle(
                user: $user,
                quantity: $payment->project_slots,
                type: 'purchase',
                source: $payment->provider,
                reason: "Pago {$payment->provider_payment_id}",
                metadata: [
                    'payment_id' => $payment->id,
                    'provider_payment_id' => $payment->provider_payment_id,
                    'product_code' => $payment->product_code,
                ],
            );

            return $payment->refresh();
        });
    }
}
