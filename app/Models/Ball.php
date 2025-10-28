<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ball extends Model
{
    protected $fillable = [
        'date',
        'time',
        'name',
        'second_name',
    ];
}
