<?php

namespace App\Models;

use App\Traits\HasAudit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Marca extends Model
{
    use HasAudit, SoftDeletes;

    protected $table = 'ust_marcas';

    protected $primaryKey = 'id_marca';

    public $timestamps = true;

    protected $fillable = [
        'nom_marca',
    ];

    protected $casts = [
        'created_at' => 'datetime:Y-m-d H:i',
        'updated_at' => 'datetime:Y-m-d H:i',
        'deleted_at' => 'datetime:Y-m-d H:i',
    ];

    public function bienes()
    {
        return $this->hasMany(Bien::class, 'id_marca', 'id_marca');
    }

    public function componentes()
    {
        return $this->hasMany(Componente::class, 'id_marca', 'id_marca');
    }
}
