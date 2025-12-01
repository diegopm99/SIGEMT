<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dependencia extends Model
{
    use HasFactory;

    protected $table = 't_m_dependencias';

    protected $primaryKey = 'depcodigo';

    protected $keyType = 'string';

    public $incrementing = false;

    protected $fillable = [];

    public function bienes()
    {
        return $this->belongsToMany(
            Bien::class,
            'ust_dependencias_bienes',
            'depcodigo',
            'id_bien'
        )
            ->using(DependenciaBien::class)
            ->withPivot(
                'id_dep_bien',
                'uejcodigo',
                'id_relacion',
                'fecha_inicio',
                'fecha_fin',
                'ubic_fisica',
                'observaciones',
                'origen'
            )
            ->withTimestamps();
    }
}
