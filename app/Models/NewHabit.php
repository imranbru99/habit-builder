<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NewHabit extends Model
{
    protected $table = 'new_habits';

    protected $fillable = ['habit', 'cue', 'tiny_action', 'reward'];

    protected $casts = [];
}
