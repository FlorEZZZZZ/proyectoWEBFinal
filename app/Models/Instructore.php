<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Instructore extends Model
{
    protected $table      = 'tbl_instructores';
    protected $primaryKey = 'NIS';
    public    $incrementing = true;
    protected $keyType    = 'int';
    public    $timestamps = false;

    protected $casts = [
        'NumDoc'                       => 'int',
        'Sexo'                         => 'int',
        'FechaNac'                     => 'date',
        'tbl_tiposdocumentos_NIS'      => 'int',
        'tbl_eps_NIS'                  => 'int',
        'tbl_rolesadministrativos_NIS' => 'int',
    ];

    protected $fillable = [
        'NumDoc',
        'Nombres',
        'Apellidos',
        'Direccion',
        'Telefono',
        'CorreoInstitucional',
        'CorreoPersonal',
        'Sexo',
        'FechaNac',
        'tbl_tiposdocumentos_NIS',
        'tbl_eps_NIS',
        'tbl_rolesadministrativos_NIS',
    ];

    public function eps()
    {
        return $this->belongsTo(Eps::class, 'tbl_eps_NIS', 'NIS');
    }

    public function tiposdocumento()
    {
        return $this->belongsTo(Tiposdocumento::class, 'tbl_tiposdocumentos_NIS', 'NIS');
    }

    public function rolesadministrativo()
    {
        return $this->belongsTo(Rolesadministrativo::class, 'tbl_rolesadministrativos_NIS', 'NIS');
    }
}