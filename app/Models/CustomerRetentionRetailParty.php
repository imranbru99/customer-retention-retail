<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerRetentionRetailParty extends Model
{
    protected $table = 'b0070_party';

    protected $fillable = ['shopper_name', 'loyalty_code', 'visit_count', 'last_visit_on', 'channel_name', 'sequence_no'];

    protected $casts = ['last_visit_on' => 'date'];
}
