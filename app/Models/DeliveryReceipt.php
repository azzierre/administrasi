<?php

namespace App\Models;

use App\Traits\HasDatatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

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

    protected static function defaultActions($row)
    {
        $modelName = class_basename($row);
        $kebab = Str::kebab($modelName);
        $plural = Str::plural($kebab);
        $user = auth()->user();

        $html = '<div class="action-btn" style="display:flex; align-items:center; gap:2px;">';

        $canEdit = $user?->can("$plural.edit");
        $canDelete = $user?->can("$plural.delete");

        if ($canEdit) {
            $editUrl = route("$plural.edit", $row->id);
            $html .= '
            <a href="' . $editUrl . '" class="h3 text-info mb-0 me-2">
                <i class="mdi mdi-pencil"></i>
            </a>
            ';
        }

        if ($canDelete) {
            $deleteUrl = route("$plural.destroy", $row->id);
            $html .= '
            <form action="' . $deleteUrl . '" method="POST" style="display:inline-block;">
                ' . csrf_field() . method_field('DELETE') . '
                <button type="submit" class="h3 border-0 bg-transparent text-danger mb-0 btn-confirm"
                    data-title="Delete ' . ucfirst($kebab) . '"
                    data-text="Are you sure you want to delete this ' . $kebab . '?"
                >
                    <i class="mdi mdi-delete"></i>
                </button>
            </form>
            ';
        }

        // Preview/Print button (open new tab)
        $printUrl = route('delivery-receipts.pdf.preview', $row->id);
        $html .= '
            <a href="' . $printUrl . '" target="_blank" class="h3 text-success mb-0 ms-2">
                <i class="mdi mdi-printer"></i>
            </a>
        ';

        $html .= '</div>';

        return $html ?: '-';
    }
}