<?php

namespace App\Models;

use App\Traits\HasAudit;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Database\Eloquent\SoftDeletes;

class EnteBien extends Pivot
{
    use HasAudit, SoftDeletes;

    protected $table = 'ust_entes_bienes';

    protected $primaryKey = 'id_ente_bien';

    public $timestamps = true;

    protected $fillable = [
        'entcodigo',
        'id_bien',
        'fecha_inicio',
        'fecha_fin',
        'observaciones',
        'vinculo',
        'origen',
        'uejcodigo',
        'id_relacion',
    ];

    protected $casts = [
        'fecha_inicio' => 'datetime:Y-m-d H:i',
        'fecha_fin' => 'datetime:Y-m-d H:i',
        'created_at' => 'datetime:Y-m-d H:i',
        'updated_at' => 'datetime:Y-m-d H:i',
        'deleted_at' => 'datetime:Y-m-d H:i'
    ];
}
