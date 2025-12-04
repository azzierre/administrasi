<?php

namespace App\Models;

use App\Traits\HasDatatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DeliveryReceipt extends Model
{
    use HasFactory, SoftDeletes, HasDatatable;

    protected $fillable = [
        'description',
        'received_date',
        'receiver_name',
        'sender_name',
        'status',
        'uploaded_by',
    ];

    protected $dates = [
        'received_date',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    public function uploadedBy()
    {
        return $this->belongsTo(\App\Models\User::class, 'uploaded_by');
    }
}