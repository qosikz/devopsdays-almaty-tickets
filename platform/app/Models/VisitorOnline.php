<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use OwenIt\Auditing\Contracts\Auditable;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\Model;

class VisitorOnline extends Model
{
    use HasRoles;
    use HasFactory;
    use HasApiTokens;

    protected $table = 'online_users';

    protected $fillable = [
        'lastname',
        'firstname',
        'company',
        'position',
        'phone',
        'email',
        'price',
        'payment_status',
        'came_from',
        'city',
        'shirt_size',
        'type'
    ];

    protected $hidden = [
        'password'
    ];

    public const ROLE_ORGANIZATION_DIRECTOR = 'Директор организации', ROLE_ORGANIZATION_MANAGER = 'Менеджер организации';


    public function addresses()
    {
        return $this->hasMany(UsersAddress::class, 'user_id', 'id');
    }

    public function organizations()
    {
        return $this->belongsTo(Organization::class, 'organization_id', 'id');
    }

    public function getFullNameAttribute()
    {
        return $this->firstname
            . ' ' . $this->middlename
            . ' ' . $this->lastname;
    }

    public function getPhotoWithFullPathAttribute()
    {
        return $this->attributes['photo'] ? asset('storage/'.$this->attributes['photo']) : null;
    }

    public function workExperiencies()
    {
        return $this->hasMany(UserWorkExperiency::class)
            ->orderByDesc('id');
    }

    public function technologies()
    {
        return $this->hasMany(UserTechnology::class)
            ->orderByDesc('id');
    }

    public function getFullName()
    {
        return $this->firstname.' '.$this->lastname;
    }
}
