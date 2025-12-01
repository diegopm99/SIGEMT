<?php

namespace App\Models;

use App\Traits\HasAudit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tipo extends Model
{
    use HasAudit, SoftDeletes;

    protected $table = 'ust_tipos';

    protected $primaryKey = 'id_tipo';

    public $timestamps = true;

    protected $fillable = [
        'nom_tipo',
        'descripcion',
        'id_cat',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'id_cat', 'id_cat');
    }

    public function bienes()
    {
        return $this->hasMany(Bien::class, 'id_tipo', 'id_tipo');
    }

    public function componentes()
    {
        return $this->hasMany(Componente::class, 'id_tipo', 'id_tipo');
    }

    public function software(){
        return $this->hasMany(Software::class, 'id_tipo', 'id_tipo');
    }
}
