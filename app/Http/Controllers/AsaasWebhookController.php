<?php

namespace App\Http\Controllers;

use App\Core\Models\Subscription;
use App\Core\Services\SubscriptionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AsaasWebhookController extends Controller
{
    protected SubscriptionService $subscriptionService;

    public function __construct(SubscriptionService $subscriptionService)
    {
        $this->subscriptionService = $subscriptionService;
    }

    /**
     * Processar webhook do Asaas
     * 
     * Eventos suportados:
     * - PAYMENT_CREATED: Pagamento criado
     * - PAYMENT_CONFIRMED: Pagamento confirmado
     * - PAYMENT_RECEIVED: Pagamento recebido
     * - PAYMENT_REFUSED: Pagamento recusado
     * - PAYMENT_OVERDUE: Pagamento vencido
     * - SUBSCRIPTION_DELETED: Assinatura cancelada
     */
    public function handle(Request $request)
    {
        $event = $request->input('event');
        $payment = $request->input('payment');
        $subscription = $request->input('subscription');

        Log::info('Asaas Webhook Received', [
            'event' => $event,
            'payment' => $payment,
            'subscription' => $subscription,
        ]);

        try {
            switch ($event) {
                case 'PAYMENT_CREATED':
                    $this->handlePaymentCreated($payment);
                    break;

                case 'PAYMENT_CONFIRMED':
                case 'PAYMENT_RECEIVED':
                    $this->handlePaymentConfirmed($payment);
                    break;

                case 'PAYMENT_REFUSED':
                    $this->handlePaymentRefused($payment);
                    break;

                case 'PAYMENT_OVERDUE':
                    $this->handlePaymentOverdue($payment);
                    break;

                case 'SUBSCRIPTION_DELETED':
                    $this->handleSubscriptionDeleted($subscription);
                    break;

                default:
                    Log::warning('Evento desconhecido do Asaas', [
                        'event' => $event,
                        'data' => $request->all(),
                    ]);
            }

            return response()->json(['success' => true], 200);
        } catch (\Exception $e) {
            Log::error('Erro ao processar webhook do Asaas', [
                'event' => $event,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            // Retornar 200 mesmo em caso de erro para evitar retentativas do Asaas
            // O erro já foi logado para investigação
            return response()->json(['success' => false, 'error' => $e->getMessage()], 200);
        }
    }

    /**
     * Handler para PAYMENT_CREATED
     * Pagamento foi criado, aguardando confirmação
     */
    protected function handlePaymentCreated(array $payment)
    {
        Log::info('Payment Created', [
            'payment_id' => $payment['id'] ?? null,
            'subscription_id' => $payment['subscription'] ?? null,
        ]);
    }

    /**
     * Handler para PAYMENT_CONFIRMED e PAYMENT_RECEIVED
     * Pagamento confirmado - ativar assinatura
     */
    protected function handlePaymentConfirmed(array $payment)
    {
        $subscriptionId = $payment['subscription'] ?? null;

        if (!$subscriptionId) {
            // Payment avulso (não associado a subscription) - apenas logar
            Log::info('Payment confirmado/recebido sem subscription_id (pagamento avulso)', [
                'payment_id' => $payment['id'] ?? null,
                'customer_id' => $payment['customer'] ?? null,
                'value' => $payment['value'] ?? null,
            ]);
            return;
        }

        $subscription = Subscription::where('asaas_subscription_id', $subscriptionId)
            ->first();

        if (!$subscription) {
            Log::warning('Subscription não encontrada para payment confirmed', [
                'asaas_subscription_id' => $subscriptionId,
            ]);
            return;
        }

        // Sincronizar status com Asaas
        $this->subscriptionService->syncSubscriptionStatus($subscription);

        // Se estava em trial, mudar para active
        if ($subscription->status === 'trial') {
            $subscription->update(['status' => 'active']);
        }

        Log::info('Payment confirmed - Subscription ativada', [
            'subscription_id' => $subscription->id,
            'payment_id' => $payment['id'] ?? null,
        ]);
    }

    /**
     * Handler para PAYMENT_REFUSED
     * Pagamento recusado - notificar tenant
     */
    protected function handlePaymentRefused(array $payment)
    {
        $subscriptionId = $payment['subscription'] ?? null;

        if (!$subscriptionId) {
            return;
        }

        $subscription = Subscription::where('asaas_subscription_id', $subscriptionId)
            ->first();

        if ($subscription) {
            // Sincronizar status
            $this->subscriptionService->syncSubscriptionStatus($subscription);

            Log::warning('Payment refused', [
                'subscription_id' => $subscription->id,
                'payment_id' => $payment['id'] ?? null,
            ]);

            // TODO: Enviar notificação ao tenant sobre pagamento recusado
        }
    }

    /**
     * Handler para PAYMENT_OVERDUE
     * Pagamento vencido
     */
    protected function handlePaymentOverdue(array $payment)
    {
        $subscriptionId = $payment['subscription'] ?? null;

        if (!$subscriptionId) {
            return;
        }

        $subscription = Subscription::where('asaas_subscription_id', $subscriptionId)
            ->first();

        if ($subscription) {
            // Sincronizar status
            $this->subscriptionService->syncSubscriptionStatus($subscription);

            Log::warning('Payment overdue', [
                'subscription_id' => $subscription->id,
                'payment_id' => $payment['id'] ?? null,
            ]);

            // TODO: Enviar notificação ao tenant sobre pagamento vencido
        }
    }

    /**
     * Handler para SUBSCRIPTION_DELETED
     * Assinatura cancelada
     */
    protected function handleSubscriptionDeleted(array $subscriptionData)
    {
        $subscriptionId = $subscriptionData['id'] ?? null;

        if (!$subscriptionId) {
            Log::warning('Subscription deleted sem ID', $subscriptionData);
            return;
        }

        $subscription = Subscription::where('asaas_subscription_id', $subscriptionId)
            ->first();

        if ($subscription) {
            $subscription->update(['status' => 'cancelled']);

            Log::info('Subscription cancelled via webhook', [
                'subscription_id' => $subscription->id,
                'asaas_subscription_id' => $subscriptionId,
            ]);
        } else {
            Log::warning('Subscription não encontrada para cancelamento', [
                'asaas_subscription_id' => $subscriptionId,
            ]);
        }
    }
}
