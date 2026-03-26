<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Aprendice extends Model
{
    protected $table      = 'tbl_aprendices';
    protected $primaryKey = 'NIS';
    public    $incrementing = true;             // ← corregido: NIS es AUTO_INCREMENT
    protected $keyType    = 'int';
    public    $timestamps = false;

    protected $casts = [
        'NumDoc'                       => 'int',  // ← NIS quitado: es autoincremental
        'Sexo'                         => 'int',
        'FechaNac'                     => 'date',
        'tbl_sexos_NIS'                => 'int',
        'tbl_tiposdocumentos_NIS'      => 'int',
        'tbl_programasdeformacion_NIS' => 'int',
        'tbl_centrodeformacion_NIS'    => 'int',
        'tbl_eps_NIS'                  => 'int',
    ];

    protected $fillable = [
        'NumDoc',                               // ← NIS quitado: es autoincremental
        'Nombres',
        'Apellidos',
        'Direccion',
        'Telefono',
        'CorreoInstitucional',
        'CorreoPersonal',
        'Sexo',
        'FechaNac',
        'tbl_sexos_NIS',
        'tbl_tiposdocumentos_NIS',
        'tbl_programasdeformacion_NIS',
        'tbl_centrodeformacion_NIS',
        'tbl_eps_NIS',
    ];

    public function centrodeformacion(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Centrodeformacion::class, 'tbl_centrodeformacion_NIS', 'NIS');
    }

    public function eps(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Eps::class, 'tbl_eps_NIS', 'NIS');
    }

    public function programasdeformacion(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Programasdeformacion::class, 'tbl_programasdeformacion_NIS', 'NIS');
    }

    public function tiposdocumento(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Tiposdocumento::class, 'tbl_tiposdocumentos_NIS', 'NIS');
    }

    public function sexo(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Sexo::class, 'tbl_sexos_NIS', 'NIS');
    }

    public function getRouteKeyName(): string
    {
        return 'NIS';
    }
}