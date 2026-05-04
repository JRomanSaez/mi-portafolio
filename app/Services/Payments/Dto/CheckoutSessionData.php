<?php

namespace App\Services\Payments\Dto;

class CheckoutSessionData
{
    public function __construct(
        public readonly string $provider,
        public readonly string $providerPaymentId,
        public readonly string $checkoutUrl,
        public readonly array $webhookPayload,
    ) {}
}
