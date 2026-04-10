<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Destination extends Model
{
    protected $table = 'destinations';

    protected $fillable=[
        'name',
        'category',
        'description',
        'location',
        'estimated_budget',
        'status',
        'image'
    ];
}
