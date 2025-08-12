<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AccessConfig extends Model
{
    protected $fillable = [
        'role_id',
        'form_id',
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function forms()
    {
        return $this->hasOne(Form::class, 'id', 'form_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function roles()
    {
        return $this->hasOne(Role::class, 'id', 'role_id');
    }
}
