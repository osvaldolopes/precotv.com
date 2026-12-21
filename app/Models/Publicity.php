<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Publicity extends Model
{
    protected $table = 'publicities';
    protected $primaryKey = 'pub_id';

    protected $fillable = [
        'pub_departament_id',
        'pub_description',
        'pub_url',
        'pub_video',
    ];
}