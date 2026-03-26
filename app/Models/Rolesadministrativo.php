<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rolesadministrativo extends Model
{
    protected $table      = 'tbl_rolesadministrativos';
    protected $primaryKey = 'NIS';
    public    $incrementing = true;
    protected $keyType    = 'int';
    public    $timestamps = true;

    protected $fillable = [
        'Descripcion',
    ];

    public function entecoformadores()
    {
        return $this->hasMany(Entecoformadore::class, 'tbl_rolesadministrativos_NIS', 'NIS');
    }
}
