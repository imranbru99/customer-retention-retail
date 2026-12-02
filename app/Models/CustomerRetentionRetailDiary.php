<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerRetentionRetailDiary extends Model
{
    protected $table = 'b0070_diary';

    protected $fillable = ['entry_title', 'owner_name', 'location_name', 'severity', 'witness_name', 'public_flag'];

    protected $casts = ['public_flag' => 'boolean'];
}
