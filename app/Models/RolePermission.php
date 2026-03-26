<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RolePermission extends Model
{
    protected $table = 'role_permissions';

    protected $fillable = [
        'role_id',
        'view',
    ];

    public function rol()
    {
        return $this->belongsTo(Rolesadministrativo::class, 'role_id', 'NIS');
    }
}