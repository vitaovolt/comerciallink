<?php

namespace App\Http\Controllers;

use App\Core\Models\Tenant;
use App\Core\Services\SubscriptionService;
use App\Core\Services\TenantService;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class AuthController extends Controller
{
    /**
     * Exibe a tela de login
     */
    public function showLoginForm(): Response
    {
        return Inertia::render('Auth/Login');
    }

    /**
     * Processa o login
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
            'remember' => 'boolean',
        ]);

        // Desabilitar Global Scope temporariamente durante autenticação
        // para evitar loop infinito
        User::disableTenantScope();
        try {
            $user = User::where('email', $credentials['email'])->first();
        } finally {
            User::enableTenantScope();
        }

        // Verificar se usuário existe e senha está correta
        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['As credenciais fornecidas estão incorretas.'],
            ]);
        }

        // Verificar se o tenant do usuário está ativo
        // Buscar tenant diretamente para evitar loop infinito com Global Scope
        $tenant = $user->tenant_id ? Tenant::find($user->tenant_id) : null;
        if ($tenant && !$tenant->isActive()) {
            throw ValidationException::withMessages([
                'email' => ['Sua conta está inativa. Entre em contato com o suporte.'],
            ]);
        }

        // Fazer login
        Auth::login($user, $credentials['remember'] ?? false);

        // O SetTenantMiddleware vai definir o tenant automaticamente
        // Mas vamos garantir que está definido aqui também
        // Buscar diretamente pelo ID para evitar loop infinito
        if ($user->tenant_id) {
            $tenant = Tenant::find($user->tenant_id);
            if ($tenant) {
                TenantService::setCurrentTenant($tenant);
            }
        }

        $request->session()->regenerate();

        return redirect()->intended('/dashboard');
    }

    /**
     * Exibe a tela de registro
     */
    public function showRegisterForm(): Response
    {
        return Inertia::render('Auth/Register');
    }

    /**
     * Processa o registro
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'tenant_name' => 'required|string|max:255',
        ]);

        // Criar tenant primeiro (sem isolamento)
        // Garantir que o slug seja único
        $baseSlug = Str::slug($validated['tenant_name']);
        $slug = $baseSlug;
        $counter = 1;
        
        // Se o slug já existir, adicionar um número até encontrar um único
        while (Tenant::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }
        
        $tenant = Tenant::create([
            'name' => $validated['tenant_name'],
            'slug' => $slug,
            'active' => true,
            'trial_ends_at' => now()->addDays(14), // 14 dias de trial
        ]);

        // Desabilitar Global Scope temporariamente durante criação
        User::disableTenantScope();
        try {
            // Criar usuário admin do tenant
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'tenant_id' => $tenant->id,
                'is_admin' => true, // Primeiro usuário é admin
            ]);
        } finally {
            User::enableTenantScope();
        }

        // Criar assinatura trial no Asaas
        try {
            $subscriptionService = app(SubscriptionService::class);
            $subscriptionService->createSubscriptionForTenant($tenant, [
                'plan' => 'basic',
                'trial_days' => 14,
                'value' => 0, // Valor durante trial
                'billing_type' => 'CREDIT_CARD',
                'cycle' => 'MONTHLY',
                'description' => "Assinatura {$tenant->name}",
            ]);
        } catch (\Exception $e) {
            // Se falhar ao criar no Asaas, criar apenas localmente
            // Isso permite que o sistema continue funcionando mesmo se Asaas estiver offline
            \Log::error('Erro ao criar subscription no Asaas durante registro', [
                'tenant_id' => $tenant->id,
                'error' => $e->getMessage(),
            ]);

            // Criar subscription local como fallback
            $tenant->subscriptions()->create([
                'plan' => 'trial',
                'status' => 'trial',
                'trial_ends_at' => now()->addDays(14),
            ]);
        }

        // Fazer login automaticamente
        Auth::login($user);
        TenantService::setCurrentTenant($tenant);

        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }

    /**
     * Processa o logout
     */
    public function logout(Request $request)
    {
        Auth::logout();
        TenantService::clearCurrentTenant();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    /**
     * Exibe a tela de recuperação de senha
     */
    public function showForgotPasswordForm(): Response
    {
        return Inertia::render('Auth/ForgotPassword');
    }

    /**
     * Envia email de recuperação de senha
     */
    public function sendResetLinkEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        // Desabilitar Global Scope temporariamente durante busca
        User::disableTenantScope();
        try {
            $user = User::where('email', $request->email)->first();
        } finally {
            User::enableTenantScope();
        }

        if (!$user) {
            // Por segurança, não revelamos se o email existe ou não
            return back()->with('status', 'Se o email fornecido existir em nosso sistema, enviaremos um link de recuperação de senha.');
        }

        // Enviar email de recuperação
        $status = Password::sendResetLink(
            $request->only('email')
        );

        if ($status === Password::RESET_LINK_SENT) {
            return back()->with('status', __($status));
        }

        throw ValidationException::withMessages([
            'email' => [__($status)],
        ]);
    }

    /**
     * Exibe a tela de redefinição de senha
     */
    public function showResetPasswordForm(Request $request, string $token): Response
    {
        return Inertia::render('Auth/ResetPassword', [
            'email' => $request->email,
            'token' => $token,
        ]);
    }

    /**
     * Processa a redefinição de senha
     */
    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // Resetar senha (Laravel Password facade gerencia isso)
        // O Password facade busca o usuário através do provider configurado
        // que usa o model User diretamente, então não há problema com global scope
        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                // Desabilitar Global Scope temporariamente durante atualização
                User::disableTenantScope();
                try {
                    User::where('id', $user->id)
                        ->update([
                            'password' => Hash::make($password),
                        ]);
                } finally {
                    User::enableTenantScope();
                }
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('login')->with('status', __($status));
        }

        throw ValidationException::withMessages([
            'email' => [__($status)],
        ]);
    }
}

