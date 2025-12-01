<?php

namespace App\Models;

use App\Traits\HasAudit;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Bien extends Model
{
    use HasAudit, SoftDeletes;

    protected $table = 'ust_bienes';

    protected $primaryKey = 'id_bien';

    public $timestamps = true;
    
    protected $fillable = [
        'codigo_pat',
        'id_tipo',
        'id_marca',
        'modelo',
        'num_serie',
        'id_estado',
        'fecha_ingreso',
        'fecha_alta',
        'cod_barras',
        'descripcion',
        'otros_software',
        'garantia',
        'img_route',
        'img_name',
        'img_type'
    ];

    protected $casts = [
        'fecha_ingreso' => 'datetime:Y-m-d H:i',
        'fecha_alta' => 'datetime:Y-m-d H:i',
        'created_at' => 'datetime:Y-m-d H:i',
        'updated_at' => 'datetime:Y-m-d H:i',
        'deleted_at' => 'datetime:Y-m-d H:i',
        'garantia' => 'integer',
    ];

    public function componentes()
    {
        return $this->belongsToMany(
            Componente::class,
            'ust_bienes_componentes',
            'id_bien',
            'id_componente'
        )
            ->using(BienComponente::class)
            ->withPivot('fecha_inicio', 'fecha_fin', 'observaciones')
            ->withTimestamps()
            ->orderBy('fecha_inicio', 'desc');
    }

    public function software()
    {
        return $this->belongsToMany(
            Software::class,
            'ust_historial_software',
            'id_bien',
            'id_soft'
        )
            ->using(HistorialSoftware::class)
            ->withPivot('fecha_inicio', 'fecha_fin', 'observaciones')
            ->withTimestamps()
            ->orderBy('fecha_inicio', 'desc');
    }

    public function entes()
    {
        return $this->belongsToMany(
            Ente::class,
            'ust_entes_bienes',
            'id_bien',
            'entcodigo'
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
                'origen'
            )
            ->withTimestamps()
            ->orderBy('fecha_inicio', 'desc');
    }

    public function dependencias()
    {
        return $this->belongsToMany(
            Dependencia::class,
            'ust_dependencias_bienes',
            'id_bien',
            'depcodigo'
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
            ->withTimestamps()
            ->orderBy('fecha_inicio', 'desc');
    }

    public function historialEntes()
    {
        return $this->hasMany(EnteBien::class, 'id_bien');
    }

    public function mantenimientos()
    {
        return $this->hasMany(Mantenimiento::class, 'id_bien', 'id_bien');
    }

    public function tipo()
    {
        return $this->belongsTo(Tipo::class, 'id_tipo', 'id_tipo');
    }

    public function marca()
    {
        return $this->belongsTo(Marca::class, 'id_marca', 'id_marca');
    }

    public function estado()
    {
        return $this->belongsTo(Estado::class, 'id_estado', 'id_estado');
    }

}
