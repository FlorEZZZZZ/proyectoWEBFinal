<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tiposdocumento extends Model
{
    protected $table      = 'tbl_tiposdocumentos';
    protected $primaryKey = 'NIS';                  // ← corregido: era 'nis'
    public    $incrementing = true;
    protected $keyType    = 'int';
    public    $timestamps = true;

    protected $fillable = [
        'Denominacion',
        'Observaciones',                             // ← NIS quitado: es autoincremental
    ];

    public function aprendices()
    {
        return $this->hasMany(Aprendice::class, 'tbl_tiposdocumentos_NIS', 'NIS');
    }

    public function instructores()
    {
        return $this->hasMany(Instructore::class, 'tbl_tiposdocumentos_NIS', 'NIS');
    }

    public function entecoformadores()
    {
        return $this->hasMany(Entecoformadore::class, 'tbl_tiposdocumentos_NIS', 'NIS');
    }
}