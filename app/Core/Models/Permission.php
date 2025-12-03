<?php

namespace App\Core\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Permission extends Model
{
    use HasFactory;

    protected $fillable = [
        'module_id',
        'name',
        'slug',
        'description',
    ];

    protected $casts = [
        'module_id' => 'integer',
    ];

    /**
     * Relacionamento com módulo
     */
    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class);
    }

    /**
     * Relacionamento com roles (many-to-many)
     */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'role_permissions')
            ->withTimestamps();
    }

    /**
     * Scope para buscar permissões de um módulo específico
     */
    public function scopeForModule($query, string $moduleSlug)
    {
        return $query->whereHas('module', function ($q) use ($moduleSlug) {
            $q->where('slug', $moduleSlug);
        });
    }

    /**
     * Scope para buscar permissões sem módulo (globais)
     */
    public function scopeGlobal($query)
    {
        return $query->whereNull('module_id');
    }
}







