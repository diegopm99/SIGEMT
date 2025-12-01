<?php

namespace App\Models;

use App\Traits\HasAudit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Categoria extends Model
{
    use HasAudit, SoftDeletes;

    protected $table = 'ust_categorias';
    protected $primaryKey = 'id_cat';
    public $timestamps = true;

    protected $fillable = [
        'nom_cat',
        'descripcion'
    ];

    protected $casts = [
        'created_at' => 'datetime:Y-m-d H:i',
        'updated_at' => 'datetime:Y-m-d H:i',
        'deleted_at' => 'datetime:Y-m-d H:i',
    ];

    public function tipos()
    {
        return $this->hasMany(Tipo::class, 'id_cat', 'id_cat');
    }
}
