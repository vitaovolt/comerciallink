<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Asaas Environment
    |--------------------------------------------------------------------------
    |
    | Define o ambiente do Asaas: 'sandbox' para testes ou 'production' para produção
    |
    */
    'environment' => env('ASAAS_ENVIRONMENT', 'sandbox'),

    /*
    |--------------------------------------------------------------------------
    | Asaas API Key
    |--------------------------------------------------------------------------
    |
    | Chave de API do Asaas. Obtenha no painel do Asaas em:
    | Configurações → Integrações → API
    |
    */
    'api_key' => env('ASAAS_API_KEY'),

    /*
    |--------------------------------------------------------------------------
    | Asaas API URL
    |--------------------------------------------------------------------------
    |
    | URL base da API do Asaas. Será definida automaticamente baseada no ambiente,
    | mas pode ser sobrescrita via .env se necessário.
    |
    */
    'api_url' => env('ASAAS_API_URL', null), // Será definido no AsaasService se null

    /*
    |--------------------------------------------------------------------------
    | Webhook Secret (Opcional)
    |--------------------------------------------------------------------------
    |
    | Secret para validar webhooks do Asaas (se configurado no painel)
    |
    */
    'webhook_secret' => env('ASAAS_WEBHOOK_SECRET', null),

    /*
    |--------------------------------------------------------------------------
    | Default Trial Days
    |--------------------------------------------------------------------------
    |
    | Número padrão de dias de trial para novas assinaturas
    |
    */
    'default_trial_days' => env('ASAAS_DEFAULT_TRIAL_DAYS', 14),

    /*
    |--------------------------------------------------------------------------
    | Minimum Subscription Values
    |--------------------------------------------------------------------------
    |
    | Valores mínimos para subscriptions por tipo de cobrança (em reais)
    | O Asaas exige valores mínimos diferentes dependendo do billingType
    |
    */
    'minimum_values' => [
        'CREDIT_CARD' => 5.00,  // R$ 5,00 mínimo para cartão de crédito
        'PIX' => 1.00,          // R$ 1,00 mínimo para PIX
        'BOLETO' => 1.00,       // R$ 1,00 mínimo para boleto
        'UNDEFINED' => 1.00,    // R$ 1,00 mínimo para tipo indefinido
    ],
];

