<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChildSakhi extends Model
{
    protected $table = 'child_sakhis';

    protected $fillable = ['story_title', 'guru_name', 'moral_line', 'age_band', 'told_on', 'told', 'script'];

    protected $casts = ['told_on' => 'date', 'told' => 'boolean'];
}
