<?php

namespace App\Traits;

use Yajra\DataTables\DataTables;

trait HasDatatable
{
    public static function datatable($query = null, $config = [])
    {
        $query = $query ?: static::query();

        // Default Config
        $config = array_merge([
            'index' => true,
            'action' => true,
            'extra_columns' => [], // ['country' => fn($row) => $row->country->name]
        ], $config);

        $datatable = DataTables::of($query);

        // Index column
        if ($config['index']) {
            $datatable->addIndexColumn();
        }

        // Extra custom columns
        foreach ($config['extra_columns'] as $key => $callback) {
            $datatable->addColumn($key, $callback);
        }

        // Action column
        if ($config['action']) {
            $datatable->addColumn('action', fn($row) => static::defaultActions($row));
            $datatable->rawColumns(['action']);
        }

        return $datatable->make(true);
    }


    /**
     * Default actions (can be overridden in Model)
     */
    protected static function defaultActions($row)
    {
        $model = strtolower(class_basename($row));
        $plural = \Illuminate\Support\Str::plural($model);

        $user = auth()->user();
        $html = '';

        // Permission naming rule:
        // banks.edit → {model}.edit
        $canEdit = $user->can("{$plural}.edit");
        $canDelete = $user->can("{$plural}.delete");

        // EDIT BUTTON
        if ($canEdit) {
            $editUrl = route("{$plural}.edit", $row->id);
            $html .= '
            <a href="' . $editUrl . '" class="h3 text-info mb-0 me-2">
                <i class="mdi mdi-pencil"></i>
            </a>
        ';
        }

        // DELETE BUTTON
        if ($canDelete) {
            $deleteUrl = route("{$plural}.destroy", $row->id);
            $html .= '
            <form action="' . $deleteUrl . '" method="POST" style="display:inline-block;">
                ' . csrf_field() . method_field('DELETE') . '
                <button type="submit" class="h3 border-0 bg-transparent text-danger mb-0 btn-confirm"
                    data-title="Delete ' . ucfirst($model) . '"
                    data-text="Are you sure you want to delete this ' . $model . '?"
                >
                    <i class="mdi mdi-delete"></i>
                </button>
            </form>
        ';
        }

        return $html ?: '-';
    }
}