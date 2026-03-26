<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Regionale extends Model
{
    protected $table      = 'tbl_regionales';
    protected $primaryKey = 'NIS';
    public    $incrementing = true;
    protected $keyType    = 'int';
    public    $timestamps = true;

    protected $casts = [
        'Codigo' => 'int',
    ];

    protected $fillable = [
        'Codigo',
        'Denominacion',
        'Observaciones',
    ];

    public function centrodeformacions()
    {
        return $this->hasMany(Centrodeformacion::class, 'tbl_regionales_NIS', 'NIS');
    }
}
