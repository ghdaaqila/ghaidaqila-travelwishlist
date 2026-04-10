<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $table = 'reviews';

    protected $fillable=[
        'name',
        'rating',
        'review',
        'visit_date',
        'location',
        'image_1',
        'image_2',
        'image_3',
        'image_4',
    ];
}
