<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Profile extends Model
{
    protected $collection = 'profiles';
    protected $fillable = ['code', 'name', 'sections'];
}
