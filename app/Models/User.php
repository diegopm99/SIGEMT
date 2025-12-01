<?php

namespace App\Models;

use App\Traits\HasAudit;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasAudit, Notifiable, SoftDeletes;

    protected $table = 'ust_users';
    protected $primaryKey = 'id_user';
    public $timestamps = true;

    protected $fillable = [
        'username',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'created_at' => 'datetime:Y-m-d H:i',
        'updated_at' => 'datetime:Y-m-d H:i',
        'deleted_at' => 'datetime:Y-m-d H:i',
    ];

    public function roles()
    {
        return $this->belongsToMany(Rol::class, 'ust_role_user', 'id_user', 'id_rol')
            ->using(RoleUser::class)
            ->withPivot('created_at', 'updated_at', 'deleted_at', 'deleted_by')
            ->withTimestamps();
    }

    public function hasRole($roleName)
    {
        return $this->roles()->where('nombre', $roleName)->whereNull('ust_role_user.deleted_at')->exists();
    }
}
