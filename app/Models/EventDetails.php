<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EventDetails extends Model
{
    use HasFactory;
    public $table = 'event_details'; 
    protected $fillable = [
        'event_id',
        'event_type',
        'event_weight',
        'playerone_name',
        'playerone_flag',
        'playerone_odds',
        'playerone_points',
        'playertwo_name',
        'playertwo_flag',
        'playertwo_odds',
        'playertwo_points',
    ];
    
}
