<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessInventoryCash extends Model
{
    protected $table = 'b0926_cash';

    protected $fillable = ['currency_code', 'late_fee', 'approved_flag', 'money_note', 'method_name', 'receipt_sent'];

    protected $casts = ['late_fee' => 'decimal:2', 'approved_flag' => 'boolean', 'receipt_sent' => 'boolean'];
}
