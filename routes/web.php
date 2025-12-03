<?php

use App\Http\Controllers\AsaasWebhookController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\FornecedorController;
use App\Http\Controllers\PDVController;
use App\Http\Controllers\ProdutoController;
use App\Http\Controllers\VendaController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// Webhook do Asaas (sem CSRF protection)
Route::post('/api/webhooks/asaas', [AsaasWebhookController::class, 'handle'])
    ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class])
    ->name('webhooks.asaas');

// Rota inicial - redireciona para login se não autenticado, senão para dashboard
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
})->name('home');

// Rotas de autenticação (apenas para visitantes)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    
    Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLinkEmail'])->name('password.email');
    
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPasswordForm'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

// Rotas protegidas (requerem autenticação)
Route::middleware('auth')->group(function () {
    // Logout pode ser acessado mesmo com assinatura expirada
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // Rotas que requerem assinatura ativa ou trial válido
    Route::middleware('subscription')->group(function () {
        // Dashboard
        Route::get('/dashboard', function () {
        $user = auth()->user();
        // Buscar tenant diretamente pelo ID para evitar loop infinito
        $tenant = $user && $user->tenant_id 
            ? \App\Core\Models\Tenant::find($user->tenant_id) 
            : null;
        
        // Buscar assinatura ativa
        $subscription = null;
        if ($tenant) {
            $subscription = $tenant->subscriptions()
                ->where(function ($query) {
                    $query->where('status', 'active')
                        ->orWhere('status', 'trial');
                })
                ->orderBy('created_at', 'desc')
                ->first();
        }
        
        // Preparar dados da assinatura para o frontend
        $subscriptionData = null;
        if ($subscription) {
            $subscriptionData = [
                'id' => $subscription->id,
                'plan' => $subscription->plan,
                'status' => $subscription->status,
                'trial_ends_at' => $subscription->trial_ends_at?->toISOString(),
                'expires_at' => $subscription->expires_at?->toISOString(),
                'is_active' => $subscription->isActive(),
                'is_on_trial' => $subscription->isOnTrial(),
            ];
        }
        
        return Inertia::render('Dashboard', [
            'user' => $user,
            'tenant' => $tenant,
            'subscription' => $subscriptionData,
        ]);
    })->name('dashboard');

        // Módulo: Cadastros (Clientes, Produtos, Categorias, Fornecedores)
        Route::middleware('module:cadastros')->group(function () {
            // Clientes - CRUD completo
            Route::resource('clientes', ClienteController::class);
            
            // Produtos - CRUD completo
            Route::resource('produtos', ProdutoController::class);
            
            // Categorias - CRUD completo
            Route::resource('categorias', CategoriaController::class);
            
            // Fornecedores - CRUD completo
            Route::resource('fornecedores', FornecedorController::class);
        });
        
        // Módulo: Estoque
        Route::middleware('module:estoque')->group(function () {
            // IMPORTANTE: Rotas específicas devem vir ANTES das rotas com parâmetros
            Route::get('/estoque', [\App\Http\Controllers\EstoqueController::class, 'index'])->name('estoque.index');
            Route::get('/estoque/create', [\App\Http\Controllers\EstoqueController::class, 'create'])->name('estoque.create');
            Route::post('/estoque', [\App\Http\Controllers\EstoqueController::class, 'store'])->name('estoque.store');
            Route::get('/estoque/movimentacoes', [\App\Http\Controllers\EstoqueController::class, 'movimentacoes'])->name('estoque.movimentacoes');
            Route::get('/estoque/movimentacoes/{movimentacao}', [\App\Http\Controllers\EstoqueController::class, 'showMovimentacao'])->name('estoque.movimentacoes.show');
            // Rota com parâmetro deve vir por último
            Route::get('/estoque/{produto}', [\App\Http\Controllers\EstoqueController::class, 'show'])->name('estoque.show');
        });
        
        // Módulo: PDV (Ponto de Venda)
        Route::middleware('module:pdv')->group(function () {
            // Rotas do PDV
            Route::get('/pdv', [PDVController::class, 'index'])->name('pdv.index');
            Route::post('/pdv/buscar-produto', [PDVController::class, 'buscarProduto'])->name('pdv.buscar-produto');
            Route::post('/pdv/buscar-codigo-barras', [PDVController::class, 'buscarPorCodigoBarras'])->name('pdv.buscar-codigo-barras');
            Route::post('/pdv/buscar-cliente', [PDVController::class, 'buscarCliente'])->name('pdv.buscar-cliente');
            Route::post('/pdv/verificar-estoque', [PDVController::class, 'verificarEstoque'])->name('pdv.verificar-estoque');
            Route::post('/pdv/calcular-troco', [PDVController::class, 'calcularTroco'])->name('pdv.calcular-troco');
            Route::post('/pdv/criar-venda', [PDVController::class, 'criarVenda'])->name('pdv.criar-venda');
            
            // Rotas de Vendas (histórico e detalhes)
            Route::get('/vendas', [VendaController::class, 'index'])->name('vendas.index');
            Route::get('/vendas/do-dia', [VendaController::class, 'vendasDoDia'])->name('vendas.do-dia');
            Route::get('/vendas/{venda}', [VendaController::class, 'show'])->name('vendas.show');
            Route::post('/vendas/{venda}/cancelar', [VendaController::class, 'cancelar'])->name('vendas.cancelar');
        });
        
        // Configurações
        Route::get('/configuracoes', [\App\Http\Controllers\ConfiguracaoController::class, 'index'])->name('configuracoes.index');
        Route::post('/configuracoes/modulos/toggle', [\App\Http\Controllers\ConfiguracaoController::class, 'toggleModule'])->name('configuracoes.modulos.toggle');
        Route::post('/configuracoes/estoque/tipo', [\App\Http\Controllers\ConfiguracaoController::class, 'updateEstoqueTipo'])->name('configuracoes.estoque.tipo');
        Route::post('/configuracoes/{moduleSlug}', [\App\Http\Controllers\ConfiguracaoController::class, 'updateModuleConfig'])->name('configuracoes.module.update');
    });
});

// Rota para assinatura expirada (sem middleware de subscription)
Route::middleware('auth')->get('/subscription/expired', function () {
    return Inertia::render('Subscription/Expired');
})->name('subscription.expired');
