<?php

namespace App\Core\Services;

use App\Core\Models\Subscription;
use App\Core\Models\Tenant;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class SubscriptionService
{
    protected AsaasService $asaasService;

    public function __construct(AsaasService $asaasService)
    {
        $this->asaasService = $asaasService;
    }

    /**
     * Criar assinatura para um tenant (com trial)
     * 
     * @param Tenant $tenant Tenant para criar assinatura
     * @param array $planData Dados do plano
     * @return Subscription Subscription criada
     */
    public function createSubscriptionForTenant(Tenant $tenant, array $planData = []): Subscription
    {
        try {
            // Obter usuário admin do tenant para dados do customer
            $adminUser = $tenant->users()->where('is_admin', true)->first();
            
            if (!$adminUser) {
                throw new \Exception('Usuário admin não encontrado para o tenant');
            }

            // 1. Criar customer no Asaas
            $customerData = [
                'name' => $tenant->name,
                'email' => $adminUser->email,
                'cpfCnpj' => $planData['cpf_cnpj'] ?? '',
                'phone' => $planData['phone'] ?? '',
                'postalCode' => $planData['postal_code'] ?? '',
                'address' => $planData['address'] ?? '',
                'addressNumber' => $planData['address_number'] ?? '',
                'complement' => $planData['complement'] ?? '',
                'province' => $planData['province'] ?? '',
                'city' => $planData['city'] ?? '',
                'state' => $planData['state'] ?? '',
            ];

            // Remover campos vazios
            $customerData = array_filter($customerData, function ($value) {
                return $value !== '' && $value !== null;
            });

            $asaasCustomer = $this->asaasService->createCustomer($customerData);

            // 2. Criar subscription no Asaas com trial
            $trialDays = $planData['trial_days'] ?? config('asaas.default_trial_days', 14);
            $billingType = $planData['billing_type'] ?? 'CREDIT_CARD'; // CREDIT_CARD, PIX, BOLETO
            
            // O Asaas exige valores mínimos diferentes por tipo de cobrança:
            // - CREDIT_CARD: R$ 5,00 mínimo
            // - PIX/BOLETO: R$ 1,00 mínimo
            $minimumValues = config('asaas.minimum_values', [
                'CREDIT_CARD' => 5.00,
                'PIX' => 1.00,
                'BOLETO' => 1.00,
                'UNDEFINED' => 1.00,
            ]);
            
            $minimumValue = $minimumValues[$billingType] ?? $minimumValues['UNDEFINED'];
            
            // Durante trial, usamos o valor mínimo aceito pelo Asaas
            // Quando o trial acabar e o primeiro pagamento for processado, o valor real será usado
            $subscriptionValue = $planData['value'] ?? $minimumValue;
            if ($subscriptionValue < $minimumValue) {
                $subscriptionValue = $minimumValue;
            }
            
            $subscriptionData = [
                'customer' => $asaasCustomer['id'],
                'billingType' => $billingType,
                'value' => $subscriptionValue,
                'nextDueDate' => Carbon::now()->addDays($trialDays)->format('Y-m-d'),
                'cycle' => $planData['cycle'] ?? 'MONTHLY', // MONTHLY, YEARLY
                'description' => $planData['description'] ?? "Assinatura {$tenant->name}",
            ];

            $asaasSubscription = $this->asaasService->createSubscription($subscriptionData);

            // 3. Salvar no banco de dados
            $subscription = Subscription::create([
                'tenant_id' => $tenant->id,
                'asaas_customer_id' => $asaasCustomer['id'],
                'asaas_subscription_id' => $asaasSubscription['id'],
                'plan' => $planData['plan'] ?? 'basic',
                'status' => 'trial',
                'trial_ends_at' => Carbon::now()->addDays($trialDays),
                'expires_at' => null, // Será preenchido quando trial acabar
            ]);

            Log::info('Subscription criada com sucesso', [
                'tenant_id' => $tenant->id,
                'subscription_id' => $subscription->id,
                'asaas_subscription_id' => $asaasSubscription['id'],
            ]);

            return $subscription;
        } catch (\Exception $e) {
            Log::error('Erro ao criar subscription', [
                'tenant_id' => $tenant->id,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    /**
     * Verificar status da assinatura no Asaas e atualizar localmente
     * 
     * @param Subscription $subscription Subscription para sincronizar
     * @return Subscription Subscription atualizada
     */
    public function syncSubscriptionStatus(Subscription $subscription): Subscription
    {
        try {
            $asaasSubscription = $this->asaasService->getSubscription(
                $subscription->asaas_subscription_id
            );

            // Mapear status do Asaas para nosso sistema
            $statusMap = [
                'ACTIVE' => 'active',
                'INACTIVE' => 'inactive',
                'EXPIRED' => 'expired',
                'CANCELLED' => 'cancelled',
            ];

            $newStatus = $statusMap[$asaasSubscription['status']] ?? 'unknown';

            $updateData = [
                'status' => $newStatus,
            ];

            // Atualizar expires_at se disponível
            if (isset($asaasSubscription['nextDueDate'])) {
                $updateData['expires_at'] = Carbon::parse($asaasSubscription['nextDueDate']);
            }

            $subscription->update($updateData);

            Log::info('Subscription sincronizada', [
                'subscription_id' => $subscription->id,
                'new_status' => $newStatus,
            ]);

            return $subscription->fresh();
        } catch (\Exception $e) {
            Log::error('Erro ao sincronizar subscription', [
                'subscription_id' => $subscription->id,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    /**
     * Verificar se tenant tem assinatura ativa ou trial válido
     * 
     * @param Tenant $tenant Tenant para verificar
     * @return bool True se tenant está ativo
     */
    public function isTenantActive(Tenant $tenant): bool
    {
        $subscription = $tenant->subscriptions()
            ->whereIn('status', ['trial', 'active'])
            ->latest()
            ->first();

        if (!$subscription) {
            return false;
        }

        // Se está em trial, verificar se não expirou
        if ($subscription->status === 'trial') {
            return $subscription->trial_ends_at && $subscription->trial_ends_at->isFuture();
        }

        // Se está ativa, verificar se não expirou
        if ($subscription->status === 'active') {
            return !$subscription->expires_at || $subscription->expires_at->isFuture();
        }

        return false;
    }

    /**
     * Cancelar assinatura de um tenant
     * 
     * @param Subscription $subscription Subscription para cancelar
     * @return Subscription Subscription cancelada
     */
    public function cancelSubscription(Subscription $subscription): Subscription
    {
        try {
            // Cancelar no Asaas
            $this->asaasService->cancelSubscription($subscription->asaas_subscription_id);

            // Atualizar localmente
            $subscription->update(['status' => 'cancelled']);

            Log::info('Subscription cancelada', [
                'subscription_id' => $subscription->id,
            ]);

            return $subscription->fresh();
        } catch (\Exception $e) {
            Log::error('Erro ao cancelar subscription', [
                'subscription_id' => $subscription->id,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }
}

