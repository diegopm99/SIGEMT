<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ente extends Model
{
    use HasFactory;

    protected $table = 't_perm_personal';

    protected $primaryKey = 'entcodigo';

    protected $keyType = 'string';

    public $timestamps = false;

    protected $fillable = [];

    public function bienes()
    {
        return $this->belongsToMany(
            Bien::class,
            'ust_entes_bienes',
            'entcodigo',
            'id_bien'
        )
            ->using(EnteBien::class)
            ->withPivot(
                'id_ente_bien',
                'uejcodigo',
                'id_relacion',
                'fecha_inicio',
                'fecha_fin',
                'observaciones',
                'vinculo',
                'origen',
            )
            ->withTimestamps();
    }
}
