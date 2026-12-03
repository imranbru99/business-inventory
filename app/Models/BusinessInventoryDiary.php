<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessInventoryDiary extends Model
{
    protected $table = 'b0926_diary';

    protected $fillable = ['entry_title', 'happened_on', 'owner_name', 'follow_up_on', 'severity', 'diary_note'];

    protected $casts = ['happened_on' => 'date', 'follow_up_on' => 'date'];
}
