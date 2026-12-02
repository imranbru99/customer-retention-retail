<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerRetentionRetailCrew extends Model
{
    protected $table = 'b0070_crew';

    protected $fillable = ['crew_name', 'shift_name', 'hours_week', 'skill_name', 'badge_code', 'language_name'];

    protected $casts = [];
}
