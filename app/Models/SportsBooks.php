<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SportsBooks extends Model
{
    use HasFactory;
    public $table = 'sports_books'; 
    protected $fillable = [
        'logo',
        'title',
        'description',
        'offer',
        'review',
        'play_now',
    ];
}
