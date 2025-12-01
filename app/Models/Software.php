<?php

namespace App\Models;

use App\Traits\HasAudit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Software extends Model
{
    use HasAudit, SoftDeletes;

    protected $table = 'ust_software';

    protected $primaryKey = 'id_soft';

    public $timestamps = true;

    protected $fillable = [
        'nom_soft',
        'id_tipo',
        'fabricante',
        'version',
        'observaciones'
    ];

    protected $casts = [
        'created_at' => 'datetime:Y-m-d H:i',
        'updated_at' => 'datetime:Y-m-d H:i',
        'deleted_at' => 'datetime:Y-m-d H:i',
    ];

    public function bienes()
    {
        return $this->belongsToMany(
            Bien::class,
            'ust_historial_software',
            'id_soft',
            'id_bien'
        )
            ->using(HistorialSoftware::class)
            ->withPivot('fecha_inicio', 'fecha_fin', 'observaciones')
            ->withTimestamps();
    }

    public function tipo()
    {
        return $this->belongsTo(Tipo::class, 'id_tipo', 'id_tipo');
    }

}
