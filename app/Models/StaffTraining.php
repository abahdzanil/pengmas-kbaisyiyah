<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['staff_member_id', 'name', 'year'])]
class StaffTraining extends Model
{
    public function staffMember()
    {
        return $this->belongsTo(StaffMember::class);
    }
}
