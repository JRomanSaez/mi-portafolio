<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ProjectPayment;
use App\Services\Monetization\Actions\CreateProjectSlotsCheckoutAction;
use App\Services\Monetization\Actions\GetProjectQuotaAction;
use App\Services\Monetization\Actions\HandlePaymentWebhookAction;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BillingController extends Controller
{
    public function quota(Request $request, GetProjectQuotaAction $action): JsonResponse
    {
        return response()->json($action->handle($request->user())->toArray());
    }

    public function projectSlotPacks(): JsonResponse
    {
        return response()->json(config('monetization.fake_payments.project_slot_packs'));
    }

    public function createProjectSlotsCheckout(
        Request $request,
        CreateProjectSlotsCheckoutAction $action,
    ): JsonResponse {
        $packs = array_keys(config('monetization.fake_payments.project_slot_packs'));

        $data = $request->validate([
            'product_code' => ['required', 'string', Rule::in($packs)],
        ]);

        $checkout = $action->handle($request->user(), $data['product_code']);

        return response()->json([
            'provider' => $checkout->provider,
            'provider_payment_id' => $checkout->providerPaymentId,
            'checkout_url' => $checkout->checkoutUrl,
            'fake_webhook_payload' => $checkout->webhookPayload,
        ], 201);
    }

    public function completeFakeCheckout(
        string $providerPaymentId,
        HandlePaymentWebhookAction $action,
    ): JsonResponse {
        $payment = ProjectPayment::where('provider', 'fake')
            ->where('provider_payment_id', $providerPaymentId)
            ->firstOrFail();

        $payload = $payment->metadata['webhook_payload'] ?? null;

        abort_if($payload === null, 422, 'Fake webhook payload not found.');

        $payment = $action->handle($payload);

        return response()->json([
            'paid' => true,
            'payment_id' => $payment->id,
            'project_slots' => $payment->project_slots,
        ]);
    }

    public function fakeWebhook(Request $request, HandlePaymentWebhookAction $action): JsonResponse
    {
        $payment = $action->handle($request->all());

        return response()->json([
            'processed' => true,
            'payment_id' => $payment->id,
            'status' => $payment->status,
        ]);
    }
}
