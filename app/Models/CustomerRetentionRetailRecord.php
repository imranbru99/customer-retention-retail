<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerRetentionRetailRecord extends Model
{
    protected $table = 'b0070_record';

    protected $fillable = ['counter_name', 'sku_code', 'aisle_code', 'reference_code', 'owner_name', 'external_ref'];

    protected $casts = [];
}
