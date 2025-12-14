<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lowongan extends Model
{
    protected $table = 'lowongan';

    protected $guarded = [];

    public function departemen()
    {
        return $this->belongsTo(Department::class, 'dept_id');
    }
}
