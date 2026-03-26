<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'NIS',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    public function rol()
    {
        return $this->belongsTo(Rolesadministrativo::class, 'NIS', 'NIS');
    }

    public function permissions()
    {
        return $this->hasMany(UserPermission::class);
    }

    // Verifica si el usuario puede acceder a una ruta
    public function canAccess(string $route): bool
    {
        // Administrador tiene acceso total
        if ($this->rol?->Descripcion === 'Administrador') {
            return true;
        }

        // Permiso por rol
        $rolePermission = RolePermission::where('role_id', $this->NIS)
            ->where('view', $route)
            ->exists();

        if ($rolePermission) {
            return true;
        }

        // Permiso individual extra
        return $this->permissions()
            ->where('view', $route)
            ->exists();
    }
}