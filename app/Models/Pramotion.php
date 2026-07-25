<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pramotion extends Model
{
    use HasFactory;

    public $table = 'promotions'; 
    protected $fillable = [
        'title',
        'details',
        'status',
    ];

}
