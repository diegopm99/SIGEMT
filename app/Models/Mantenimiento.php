<?php

namespace App\Models;

use App\Traits\HasAudit;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Mantenimiento extends Model
{
    use HasAudit, SoftDeletes;

    protected $table = 'ust_mantenimientos';

    protected $primaryKey = 'id_mantenimiento';

    public $timestamps = true;

    protected $fillable = [
        'id_bien',
        'realizado_por',
        'fecha_ingreso',
        'fecha_salida',
        'tipo_mantenimiento',
        'descripcion',
        'observaciones',
        'doc_route',
        'doc_name',
        'doc_type'
    ];

    protected $casts = [
        'fecha_ingreso' => 'datetime:Y-m-d H:i',
        'fecha_salida' => 'datetime:Y-m-d H:i',
        'created_at' => 'datetime:Y-m-d H:i',
        'updated_at' => 'datetime:Y-m-d H:i',
        'deleted_at' => 'datetime:Y-m-d H:i'
    ];

    public function bien()
    {
        return $this->belongsTo(Bien::class, 'id_bien', 'id_bien');
    }

    public function tecnico()
    {
        return $this->belongsTo(Tecnico::class, 'realizado_por', 'id');
    }

    public function detalles()
    {
        return $this->hasMany(DetalleMantenimiento::class, 'id_mantenimiento');
    }
}
