<?php

namespace App\Models;

use App\Traits\HasDatatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Company extends Model
{
    use HasFactory, SoftDeletes, HasDatatable;

    protected $guarded = [];

    /**
     * Relationship dengan Bank
     */
    public function bank()
    {
        return $this->belongsTo(Bank::class);
    }
}
