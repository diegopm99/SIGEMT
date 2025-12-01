<?php

namespace App\Models;

use App\Traits\HasAudit;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Database\Eloquent\SoftDeletes;

class HistorialSoftware extends Pivot
{
    use HasAudit, SoftDeletes;

    protected $table = 'ust_historial_software';

    protected $primaryKey = 'id_historial';

    public $timestamps = true;

    protected $fillable = [
        'id_bien',
        'id_soft',
        'fecha_inicio',
        'fecha_fin',
        'observaciones'
    ];

    protected $casts = [
        'fecha_inicio' => 'datetime:Y-m-d H:i',
        'fecha_fin' => 'datetime:Y-m-d H:i',
        'created_at' => 'datetime:Y-m-d H:i',
        'updated_at' => 'datetime:Y-m-d H:i',
        'deleted_at' => 'datetime:Y-m-d H:i'
    ];

    public function bien()
    {
        return $this->belongsTo(Bien::class, 'id_bien', 'id_bien');
    }

    public function software()
    {
        return $this->belongsTo(Software::class, 'id_soft', 'id_soft');
    }    
}
