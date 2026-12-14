<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Publicity extends Model
{
    use HasFactory;

    protected $primaryKey = 'publicity_id';

    protected $fillable = [
        'publicity_id',
        'publi_description',
        'publi_url',
    ];
}
