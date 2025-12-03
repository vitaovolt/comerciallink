<?php

namespace App\Console\Commands;

use App\Core\Services\AsaasService;
use Illuminate\Console\Command;

class TestAsaasConnection extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'asaas:test';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Testa a conexão com a API do Asaas';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Testando conexão com Asaas...');
        $this->newLine();

        try {
            $asaas = new AsaasService();

            $this->info('✓ AsaasService instanciado com sucesso');
            $this->info('  Ambiente: ' . config('asaas.environment'));
            $this->info('  API URL: ' . config('asaas.api_url') ?? 'https://sandbox.asaas.com/api/v3');
            $this->newLine();

            // Testar criação de um customer de teste
            $this->info('Testando criação de customer...');
            
            // Usar CPF válido para teste (formato: 00000000000)
            $customerData = [
                'name' => 'Teste Integração',
                'email' => 'teste' . time() . '@exemplo.com', // Email único para evitar conflitos
            ];
            
            // CPF é opcional no sandbox, mas se fornecido deve ser válido
            // Vamos testar sem CPF primeiro

            $customer = $asaas->createCustomer($customerData);
            
            $this->info('✓ Customer criado com sucesso!');
            $this->info('  ID: ' . $customer['id']);
            $this->info('  Nome: ' . $customer['name']);
            $this->info('  Email: ' . $customer['email']);
            $this->newLine();

            // Testar consulta do customer
            $this->info('Testando consulta de customer...');
            $retrievedCustomer = $asaas->getCustomer($customer['id']);
            
            $this->info('✓ Customer consultado com sucesso!');
            $this->newLine();

            // Limpar: deletar customer de teste
            $this->info('Limpando customer de teste...');
            $asaas->deleteCustomer($customer['id']);
            $this->info('✓ Customer de teste removido');
            $this->newLine();

            $this->info('✅ Todos os testes passaram! Conexão com Asaas está funcionando.');
            
            return Command::SUCCESS;
        } catch (\Exception $e) {
            $this->error('❌ Erro ao testar conexão com Asaas:');
            $this->error('  ' . $e->getMessage());
            $this->newLine();
            $this->warn('Verifique:');
            $this->warn('  - Se a API Key está correta no .env');
            $this->warn('  - Se o ambiente está correto (sandbox/production)');
            $this->warn('  - Se há conexão com a internet');
            
            return Command::FAILURE;
        }
    }
}
