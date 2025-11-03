<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class User extends Model
{
    protected $collection = 'users';
    protected $fillable = ['code', 'name', 'email', 'phone', 'photo', 'profile_id'];

    public function getPhotoUrlAttribute()
    {
        return $this->photo ? url('storage/users/' . $this->photo) : null;
    }
}
