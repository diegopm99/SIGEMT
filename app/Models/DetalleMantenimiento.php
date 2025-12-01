<?php

namespace App\Models;

use App\Traits\HasAudit;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Database\Eloquent\SoftDeletes;

class DetalleMantenimiento extends Pivot
{
    use HasAudit, SoftDeletes;

    protected $table = 'ust_detalle_mant';

    protected $primaryKey = 'id_detalle';

    public $timestamps = true;

    protected $fillable = [
        'id_comp_extraido',
        'id_comp_instalado',
        'id_mantenimiento',
        'observaciones'
    ];

    protected $casts = [
        'created_at' => 'datetime:Y-m-d H:i',
        'updated_at' => 'datetime:Y-m-d H:i',
        'deleted_at' => 'datetime:Y-m-d H:i'
    ];

    public function mantenimiento()
    {
        return $this->belongsTo(Mantenimiento::class, 'id_mantenimiento');
    }

    public function componenteInstalado()
    {
        return $this->belongsTo(Componente::class, 'id_comp_instalado');
    }

    public function componenteExtraido()
    {
        return $this->belongsTo(Componente::class, 'id_comp_extraido');
    }

}
