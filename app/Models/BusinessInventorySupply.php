<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessInventorySupply extends Model
{
    protected $table = 'b0926_supply';

    protected $fillable = ['supplier_name', 'item_name', 'sku_code', 'contact_name', 'min_order', 'supply_note'];

    protected $casts = [];
}
