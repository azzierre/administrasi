<?php

namespace App\Models;

use App\Traits\HasDatatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Client;
use App\Models\Quotation;
use App\Models\Company;

class JobOrder extends Model
{
    use SoftDeletes, HasDatatable;

    protected $guarded = [];

    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id');
    }

    public function quotation()
    {
        return $this->belongsTo(Quotation::class, 'quotation_id');
    }

    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id');
    }

    // Accessors used by datatable to display related values
    public function getClientNameAttribute()
    {
        return $this->client ? $this->client->name : null;
    }

    public function getQuotationAttentionAttribute()
    {
        return $this->quotation ? $this->quotation->attention_name : null;
    }
    

}
