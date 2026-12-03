<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessInventoryRecord extends Model
{
    protected $table = 'b0926_record';

    protected $fillable = ['sku_code', 'bin_code', 'expiry_on', 'due_on', 'priority_band', 'window_end'];

    protected $casts = ['expiry_on' => 'date', 'due_on' => 'date', 'window_end' => 'datetime'];
}
