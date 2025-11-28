<?php

namespace App\Models;

use App\Traits\HasDatatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Client extends Model
{
    use HasFactory, SoftDeletes, HasDatatable;

    protected $guarded = [];

    /**
     * Boot the model and attach creating event to generate code.
     */
    protected static function booted()
    {
        static::creating(function ($client) {
            // generate code only when not provided
            if (empty($client->code)) {
                $client->code = self::generateNewCode();
            }
        });
    }

    /**
     * Generate next client code in format CL-00001
     * Uses trashed records too to avoid duplicates after soft deletes.
     */
    public static function generateNewCode(): string
    {
        $prefix = 'CL-';

        $last = self::withTrashed()
            ->where('code', 'like', $prefix . '%')
            ->orderBy('id', 'desc')
            ->first();

        if ($last && preg_match('/(\d+)$/', $last->code, $m)) {
            $next = intval($m[1]) + 1;
        } else {
            $next = 1;
        }

        return $prefix . str_pad((string) $next, 5, '0', STR_PAD_LEFT);
    }
}
