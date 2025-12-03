<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Exemplo de controller que usa isolamento automático de tenant.
 * 
 * Este controller demonstra como usar o TenantController base
 * para garantir que apenas dados do tenant atual sejam acessados.
 */
class UserController extends TenantController
{
    /**
     * Lista todos os usuários do tenant atual.
     * 
     * O isolamento é automático através do trait BelongsToTenant
     * no model User, então User::all() retorna apenas usuários
     * do tenant atual.
     */
    public function index(): Response
    {
        // Aplicar filtro de tenant manualmente (User não tem Global Scope)
        $users = User::where('tenant_id', $this->getCurrentTenantId())
            ->with('tenant')
            ->orderBy('name')
            ->get();

        return Inertia::render('Users/Index', [
            'users' => $users,
            'currentTenant' => $this->getCurrentTenant(),
        ]);
    }

    /**
     * Exibe um usuário específico.
     * 
     * O isolamento garante que apenas usuários do tenant atual
     * possam ser visualizados.
     */
    public function show(User $user): Response
    {
        // Valida se o usuário pertence ao tenant atual
        // Se não pertencer, retorna 403 automaticamente
        $this->ensureModelBelongsToTenant($user);

        // Valida se o usuário pertence ao tenant atual
        $this->ensureModelBelongsToTenant($user);
        
        return Inertia::render('Users/Show', [
            'user' => $user->load('tenant'),
        ]);
    }

    /**
     * Cria um novo usuário para o tenant atual.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'username' => 'required|string|max:255|unique:users,username',
            'password' => 'required|string|min:8',
            'is_admin' => 'boolean',
        ]);

        // Definir tenant_id manualmente (User não tem Global Scope)
        $validated['tenant_id'] = $this->getCurrentTenantId();
        $user = User::create($validated);

        return redirect()->route('users.show', $user)
            ->with('success', 'Usuário criado com sucesso!');
    }

    /**
     * Atualiza um usuário.
     */
    public function update(Request $request, User $user)
    {
        // Valida se o usuário pertence ao tenant atual
        $this->ensureModelBelongsToTenant($user);

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|unique:users,email,' . $user->id,
            'username' => 'sometimes|string|max:255|unique:users,username,' . $user->id,
            'password' => 'sometimes|string|min:8',
            'is_admin' => 'boolean',
        ]);

        // Se senha foi fornecida, hash ela
        if (isset($validated['password'])) {
            $validated['password'] = bcrypt($validated['password']);
        }

        $user->update($validated);

        return redirect()->route('users.show', $user)
            ->with('success', 'Usuário atualizado com sucesso!');
    }

    /**
     * Remove um usuário.
     */
    public function destroy(User $user)
    {
        // Valida se o usuário pertence ao tenant atual
        $this->ensureModelBelongsToTenant($user);

        $user->delete();

        return redirect()->route('users.index')
            ->with('success', 'Usuário removido com sucesso!');
    }
}

