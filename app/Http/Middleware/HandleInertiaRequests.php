<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @see https://inertiajs.com/shared-data
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $shared = [
            ...parent::share($request),
        ];

        // Compartilhar dados do usuário autenticado
        if ($request->user()) {
            $user = $request->user();
            $shared['user'] = [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'is_admin' => $user->is_admin ?? false,
            ];

            // Compartilhar tenant se existir
            if ($user->tenant_id) {
                $tenant = \App\Core\Models\Tenant::find($user->tenant_id);
                if ($tenant) {
                    $shared['tenant'] = [
                        'id' => $tenant->id,
                        'name' => $tenant->name,
                        'slug' => $tenant->slug,
                        'active' => $tenant->active,
                        'trial_ends_at' => $tenant->trial_ends_at?->toISOString(),
                    ];

                    // Compartilhar módulos ativos do tenant
                    $modules = $tenant->activeModules()->get()->map(function ($module) {
                        return [
                            'id' => $module->id,
                            'name' => $module->name,
                            'slug' => $module->slug,
                            'icon' => $module->icon,
                            'order' => $module->order,
                        ];
                    });

                    $shared['modules'] = $modules->toArray();
                }
            }
        }

        return $shared;
    }
}
