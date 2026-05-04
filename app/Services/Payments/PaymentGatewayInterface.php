<?php

namespace App\Services\Payments;

use App\Models\User;
use App\Services\Payments\Dto\CheckoutSessionData;

interface PaymentGatewayInterface
{
    public function createProjectSlotsCheckout(User $user, string $productCode, array $product): CheckoutSessionData;
}
