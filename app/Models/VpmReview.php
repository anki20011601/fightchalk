<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VpmReview extends Model
{
    use HasFactory;

    public $table = 'vpm_reviews'; 
    protected $fillable = [
        'logo',
        'title',
        'description',
        'offer',
        'content1',
        'content2',
    ];
}
