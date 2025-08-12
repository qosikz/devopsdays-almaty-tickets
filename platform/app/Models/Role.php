<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $fillable = [
        'name',
        'description',
        'status_id',
    ];

    public function statuses()
    {
        return $this->hasOne(Status::class, 'id', 'status_id');
    }
}
