<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $fillable = [
        'name',
        'location',
        'birth_date',
        'description',
        'goal',
        'hobby',
        'photo',
    ];
}