<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerRetentionRetailCash extends Model
{
    protected $table = 'b0070_cash';

    protected $fillable = ['money_title', 'issued_on', 'tax_amount', 'method_name', 'chase_on', 'receipt_sent'];

    protected $casts = ['issued_on' => 'date', 'tax_amount' => 'decimal:2', 'chase_on' => 'date', 'receipt_sent' => 'boolean'];
}
