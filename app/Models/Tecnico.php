<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tecnico extends Model
{
    use HasFactory;

    protected $table = 'soptec_trab';

    protected $primaryKey = 'id';

    public $timestamps = false;

    protected $fillable = [];
}
