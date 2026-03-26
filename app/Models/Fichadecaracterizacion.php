<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fichadecaracterizacion extends Model
{
    protected $table      = 'tbl_fichadecaracterizacion';
    protected $primaryKey = 'NIS';
    public    $incrementing = true;
    protected $keyType    = 'int';                  // ← agregado
    public    $timestamps = true;

    protected $casts = [
        'Codigo'                   => 'int',
        'Cupo'                     => 'int',
        'FechaInicio'              => 'date',
        'FechaFin'                 => 'date',
        'tbl_centrodeformacion_NIS' => 'int',
    ];

    protected $fillable = [
        'Codigo',
        'Denominacion',
        'Cupo',
        'FechaInicio',
        'FechaFin',
        'Observaciones',
        'tbl_centrodeformacion_NIS',
    ];

    public function centrodeformacion()             // ← renombrado: era 'centro', más consistente
    {
        return $this->belongsTo(
            Centrodeformacion::class,
            'tbl_centrodeformacion_NIS',
            'NIS'
        );
    }

    public function programasdeformacion()          // ← renombrado: era 'programasdeformacions'
    {
        return $this->hasMany(
            Programasdeformacion::class,
            'tbl_fichadecaracterizacion_NIS',
            'NIS'
        );
    }
}