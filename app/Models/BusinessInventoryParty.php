<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessInventoryParty extends Model
{
    protected $table = 'b0926_party';

    protected $fillable = ['account_name', 'phone_no', 'city_name', 'reference_code', 'opened_on', 'quantity_count'];

    protected $casts = ['opened_on' => 'date'];
}
