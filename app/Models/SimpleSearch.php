<?php

namespace App\Models;

use App\Traits\HasDatatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SimpleSearch extends Model
{
    use HasFactory, SoftDeletes, HasDatatable;

    protected $table = 'simple_searches';

    protected $guarded = [];

    protected $casts = [
        'tanggal' => 'date',
        'nilai' => 'decimal:2',
    ];

    /**
     * Datatable configuration
     */
    public static function datatable()
    {
        $query = self::query();

        return datatables()
            ->eloquent($query)
            ->addIndexColumn()
            ->addColumn('tanggal', function ($row) {
                return $row->tanggal ? $row->tanggal->format('d/m/Y') : '-';
            })
            ->addColumn('nilai', function ($row) {
                return 'Rp ' . number_format($row->nilai ?? 0, 0, ',', '.');
            })
            ->addColumn('action', function ($row) {
                $user = auth()->user();
                $html = '';

                // Edit button
                if ($user->can('simple-searches.edit')) {
                    $html .= '<a href="' . route('simple-searches.edit', $row->id) . '" class="h3 text-info mb-0 me-2" title="Edit">
                        <i class="mdi mdi-pencil"></i>
                    </a>';
                }

                // PDF Preview button
                if ($user->can('simple-searches.view')) {
                    $html .= '<a href="' . route('simple-searches.pdf.preview', $row->id) . '" target="_blank" class="h3 text-warning mb-0 me-2" title="Preview PDF">
                        <i class="mdi mdi-file-pdf-box"></i>
                    </a>';
                }

                // Delete button
                if ($user->can('simple-searches.delete')) {
                    $html .= '<form action="' . route('simple-searches.destroy', $row->id) . '" method="POST" style="display:inline-block;">
                        ' . csrf_field() . method_field('DELETE') . '
                        <button type="submit" class="h3 border-0 bg-transparent text-danger mb-0 btn-confirm"
                            data-title="Delete Simple Search"
                            data-text="Yakin ingin menghapus data ini?">
                            <i class="mdi mdi-delete"></i>
                        </button>
                    </form>';
                }

                return $html ?: '-';
            })
            ->rawColumns(['action'])
            ->make(true);
    }
}
