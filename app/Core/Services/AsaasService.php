<?php

namespace App\Core\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AsaasService
{
    protected string $apiUrl;
    protected string $apiKey;

    public function __construct()
    {
        $this->apiKey = config('asaas.api_key');
        
        // Definir URL baseada no ambiente se não foi definida no .env
        $this->apiUrl = config('asaas.api_url');
        if (!$this->apiUrl) {
            $environment = config('asaas.environment', 'sandbox');
            $this->apiUrl = $environment === 'production'
                ? 'https://api.asaas.com/v3'
                : 'https://sandbox.asaas.com/api/v3';
        }

        if (!$this->apiKey) {
            throw new \Exception('Asaas API Key não configurada. Verifique o arquivo .env');
        }
    }

    /**
     * Faz uma requisição HTTP para a API do Asaas
     */
    protected function request(string $method, string $endpoint, array $data = []): array
    {
        $url = rtrim($this->apiUrl, '/') . '/' . ltrim($endpoint, '/');
        
        $response = Http::withHeaders([
            'access_token' => $this->apiKey,
            'Content-Type' => 'application/json',
        ])->{strtolower($method)}($url, $data);

        if (!$response->successful()) {
            $errorData = [
                'method' => $method,
                'endpoint' => $endpoint,
                'status' => $response->status(),
                'response' => $response->json(),
                'body' => $response->body(),
            ];

            Log::error('Asaas API Error', $errorData);

            $errorMessage = $response->json()['errors'][0]['description'] ?? $response->body();
            throw new \Exception("Erro ao comunicar com Asaas: {$errorMessage}");
        }

        return $response->json();
    }

    /**
     * Criar um customer no Asaas
     * 
     * @param array $data Dados do customer
     * @return array Resposta da API com dados do customer criado
     */
    public function createCustomer(array $data): array
    {
        $required = ['name', 'email'];
        foreach ($required as $field) {
            if (!isset($data[$field])) {
                throw new \Exception("Campo obrigatório faltando: {$field}");
            }
        }

        return $this->request('POST', '/customers', $data);
    }

    /**
     * Consultar um customer no Asaas
     */
    public function getCustomer(string $customerId): array
    {
        return $this->request('GET', "/customers/{$customerId}");
    }

    /**
     * Atualizar um customer no Asaas
     */
    public function updateCustomer(string $customerId, array $data): array
    {
        return $this->request('PUT', "/customers/{$customerId}", $data);
    }

    /**
     * Deletar um customer no Asaas
     */
    public function deleteCustomer(string $customerId): array
    {
        return $this->request('DELETE', "/customers/{$customerId}");
    }

    /**
     * Criar uma subscription no Asaas
     * 
     * @param array $data Dados da subscription
     * @return array Resposta da API com dados da subscription criada
     */
    public function createSubscription(array $data): array
    {
        $required = ['customer', 'billingType', 'value', 'nextDueDate'];
        foreach ($required as $field) {
            if (!isset($data[$field])) {
                throw new \Exception("Campo obrigatório faltando: {$field}");
            }
        }

        return $this->request('POST', '/subscriptions', $data);
    }

    /**
     * Consultar uma subscription no Asaas
     */
    public function getSubscription(string $subscriptionId): array
    {
        return $this->request('GET', "/subscriptions/{$subscriptionId}");
    }

    /**
     * Atualizar uma subscription no Asaas
     */
    public function updateSubscription(string $subscriptionId, array $data): array
    {
        return $this->request('PUT', "/subscriptions/{$subscriptionId}", $data);
    }

    /**
     * Cancelar uma subscription no Asaas
     */
    public function cancelSubscription(string $subscriptionId): array
    {
        return $this->request('DELETE', "/subscriptions/{$subscriptionId}");
    }

    /**
     * Consultar pagamentos de uma subscription
     */
    public function getSubscriptionPayments(string $subscriptionId): array
    {
        return $this->request('GET', "/subscriptions/{$subscriptionId}/payments");
    }

    /**
     * Listar pagamentos
     */
    public function listPayments(array $filters = []): array
    {
        $queryString = http_build_query($filters);
        $endpoint = '/payments' . ($queryString ? "?{$queryString}" : '');
        
        return $this->request('GET', $endpoint);
    }

    /**
     * Consultar um pagamento específico
     */
    public function getPayment(string $paymentId): array
    {
        return $this->request('GET', "/payments/{$paymentId}");
    }
}

