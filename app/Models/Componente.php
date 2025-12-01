<?php

namespace App\Models;

use App\Traits\HasAudit;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Componente extends Model
{
    use HasAudit, SoftDeletes;

    protected $table = 'ust_componentes';

    protected $primaryKey = 'id_componente';

    public $timestamps = true;

    protected $fillable = [
        'id_tipo',
        'id_marca',
        'capacidad',
        'modelo',
        'num_serie',
        'estado',
        'otros',
    ];

    protected $casts = [
        'created_at' => 'datetime:Y-m-d H:i',
        'updated_at' => 'datetime:Y-m-d H:i',
        'deleted_at' => 'datetime:Y-m-d H:i'
    ];

    public function bienes()
    {
        return $this->belongsToMany(
            Bien::class,
            'ust_bienes_componentes',
            'id_componente',
            'id_bien'
        )
            ->using(BienComponente::class)
            ->withPivot('fecha_inicio', 'fecha_fin', 'observaciones')
            ->withTimestamps();
    }

    public function tipo()
    {
        return $this->belongsTo(Tipo::class, 'id_tipo', 'id_tipo');
    }

    public function marca()
    {
        return $this->belongsTo(Marca::class, 'id_marca', 'id_marca');
    }

    public function detallesComoInstalado()
    {
        return $this->hasMany(DetalleMantenimiento::class, 'id_comp_instalado');
    }

    public function detallesComoExtraido()
    {
        return $this->hasMany(DetalleMantenimiento::class, 'id_comp_extraido');
    }
}
