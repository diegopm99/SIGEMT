<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Estado extends Model
{
    use HasFactory;

    use HasFactory;

    protected $table = 'ust_estados';

    protected $primaryKey = 'id_estado';

    public $timestamps = false;

    protected $guarded = [];

    public function bienes()
    {
        return $this->hasMany(Bien::class, 'id_estado', 'id_estado');
    }
}
