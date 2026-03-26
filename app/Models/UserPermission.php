<?php

// App/Models/UserPermission.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserPermission extends Model
{
    protected $table = 'user_permissions';

    protected $fillable = [
        'user_id',
        'view', // la vista o ruta que puede ver
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}