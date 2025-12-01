<?php

namespace App\Models;

use App\Traits\HasAudit;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Database\Eloquent\SoftDeletes;

class DependenciaBien extends Pivot
{
    use HasAudit, SoftDeletes;

    protected $table = 'ust_dependencias_bienes';

    protected $primaryKey = 'id_dep_bien';

    public $timestamps = true;

    protected $fillable = [
        'id_bien',
        'depcodigo',
        'uejcodigo',
        'id_relacion',
        'fecha_inicio',
        'fecha_fin',
        'ubic_fisica',
        'observaciones',
        'origen',
    ];

    protected $casts = [
        'fecha_inicio' => 'datetime:Y-m-d H:i',
        'fecha_fin' => 'datetime:Y-m-d H:i',
        'created_at' => 'datetime:Y-m-d H:i',
        'updated_at' => 'datetime:Y-m-d H:i',
        'deleted_at' => 'datetime:Y-m-d H:i'
    ];
}
