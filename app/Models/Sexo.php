<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sexo extends Model
{
    protected $table      = 'tbl_sexos';
    protected $primaryKey = 'NIS';
    public    $incrementing = true;
    protected $keyType    = 'int';
    public    $timestamps = false;

    protected $fillable = [
        'Denominacion',
    ];

    public function aprendices()
    {
        return $this->hasMany(Aprendice::class, 'tbl_sexos_NIS', 'NIS');
    }
}
