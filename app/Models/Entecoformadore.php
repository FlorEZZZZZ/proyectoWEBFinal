<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Entecoformadore extends Model
{
    protected $table      = 'tbl_entecoformadores';
    protected $primaryKey = 'NIS';
    public    $incrementing = true;
    protected $keyType    = 'int';
    public    $timestamps = false;

    protected $casts = [
        'NumDoc'                       => 'int',
        'tbl_tiposdocumentos_NIS'      => 'int',
        'tbl_rolesadministrativos_NIS' => 'int',
    ];

    protected $fillable = [
        'NumDoc',
        'RazonSocial',
        'Direccion',
        'Telefono',
        'CorreoInstitucional',
        'tbl_tiposdocumentos_NIS',       // ← debe estar exactamente así
        'tbl_rolesadministrativos_NIS',  // ← debe estar exactamente así
    ];

    public function rolesadministrativo()
    {
        return $this->belongsTo(Rolesadministrativo::class, 'tbl_rolesadministrativos_NIS', 'NIS');
    }

    public function tiposdocumento()
    {
        return $this->belongsTo(Tiposdocumento::class, 'tbl_tiposdocumentos_NIS', 'NIS');
    }
}