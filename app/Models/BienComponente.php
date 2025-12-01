<?php

namespace App\Models;

use App\Traits\HasAudit;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Database\Eloquent\SoftDeletes;

class BienComponente extends Pivot
{
    use HasAudit, SoftDeletes;

    protected $table = 'ust_bienes_componentes';

    protected $primaryKey = 'id_bien_comp';

    public $timestamps = true;

    protected $fillable = [
        'id_bien',
        'id_componente',
        'fecha_inicio',
        'fecha_fin',
        'observaciones',
    ];

    protected $casts = [
        'fecha_inicio' => 'datetime:Y-m-d H:i',
        'fecha_fin' => 'datetime:Y-m-d H:i',
        'created_at' => 'datetime:Y-m-d H:i',
        'updated_at' => 'datetime:Y-m-d H:i',
        'deleted_at' => 'datetime:Y-m-d H:i',
    ];
}
