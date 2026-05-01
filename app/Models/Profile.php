<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'position',
        'photo',
        'bio',
        'skills',
        'github',
        'linkedin',
    ];
}