<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Programasdeformacion extends Model
{
    protected $table      = 'tbl_programasdeformacion';
    protected $primaryKey = 'NIS';
    public    $incrementing = true;
    protected $keyType    = 'int';
    public    $timestamps = false;

    protected $casts = [
        'Codigo'                        => 'int',
        'tbl_fichadecaracterizacion_NIS' => 'int',  // ← restaurado
    ];

    protected $fillable = [
        'Codigo',
        'Denominacion',
        'Observaciones',
        'tbl_fichadecaracterizacion_NIS',            // ← restaurado
    ];

    public function fichadecaracterizacion()         // ← restaurado
    {
        return $this->belongsTo(
            Fichadecaracterizacion::class,
            'tbl_fichadecaracterizacion_NIS',
            'NIS'
        );
    }

    public function aprendices()
    {
        return $this->hasMany(Aprendice::class, 'tbl_programasdeformacion_NIS', 'NIS');
    }
}