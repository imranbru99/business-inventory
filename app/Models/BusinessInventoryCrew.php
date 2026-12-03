<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessInventoryCrew extends Model
{
    protected $table = 'b0926_crew';

    protected $fillable = ['crew_name', 'role_title', 'shift_name', 'phone_no', 'skill_name', 'badge_code'];

    protected $casts = [];
}
