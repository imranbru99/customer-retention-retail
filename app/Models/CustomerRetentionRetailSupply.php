<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerRetentionRetailSupply extends Model
{
    protected $table = 'b0070_supply';

    protected $fillable = ['supplier_name', 'sku_code', 'min_order', 'warehouse_name', 'supply_note', 'tax_number'];

    protected $casts = [];
}
