<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EveningNote extends Model
{
    protected $table = 'evening_notes';

    protected $fillable = ['for_date', 'finished', 'slipped', 'tomorrow', 'closed'];

    protected $casts = ['for_date' => 'date', 'closed' => 'boolean'];
}
