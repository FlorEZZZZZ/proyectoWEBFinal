<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Eps extends Model
{
    protected $table      = 'tbl_eps';
    protected $primaryKey = 'NIS';
    public    $incrementing = true;             // ← corregido: ahora es AUTO_INCREMENT
    protected $keyType    = 'int';
    public    $timestamps = true;

    protected $casts = [
        'NumDoc' => 'int',
    ];

    protected $fillable = [
        'NumDoc',                               // ← NIS quitado: es autoincremental
        'Denominacion',
        'Observaciones',
    ];

    public function aprendices()
    {
        return $this->hasMany(Aprendice::class, 'tbl_eps_NIS', 'NIS');  // ← corregido: era _nis
    }

    public function instructores()
    {
        return $this->hasMany(Instructore::class, 'tbl_eps_NIS', 'NIS'); // ← corregido: era _nis
    }
}