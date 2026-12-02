<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OnboardStep extends Model
{
    protected $table = 'onboard_steps';

    protected $fillable = ['person', 'step', 'due_on', 'done'];

    protected $casts = ['due_on' => 'date', 'done' => 'boolean'];
}
