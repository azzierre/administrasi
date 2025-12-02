<?php

namespace App\Http\Controllers;

use App\Models\Quotation;
use App\Models\Client;
use App\Models\Company;
use Illuminate\Http\Request;

class QuotationController extends Controller
{
    protected array $rules = [
        'number' => 'nullable|string|max:30',
        'subject' => 'nullable|string|max:50',
        'date' => 'nullable|date',
        'client_id' => 'nullable|exists:clients,id',
        'attention_name' => 'nullable|string|max:30',
        'job_description' => 'nullable|string|max:225',
        'company_id' => 'nullable|exists:companies,id',
        'status' => 'required|in:0,1',
    ];

    public function __construct()
    {
        $this->applyResourcePermissions('quotations');
    }

    private function fmtDate($value): string
    {
        if (empty($value)) return '-';
        try {
            return ($value instanceof \Carbon\Carbon ? $value : \Carbon\Carbon::parse($value))->format('Y-m-d');
        } catch (\Exception $e) {
            return '-';
        }
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = Quotation::with(['client', 'company', 'uploadedBy', 'modifiedBy'])->select('quotations.*');

            return Quotation::datatable($query, [
                'index' => true,
                'action' => true,
                'extra_columns' => [
                    'number' => fn($row) => $row->number ?? '-',
                    'subject' => fn($row) => $row->subject ?? '-',
                    'date' => fn($row) => $this->fmtDate($row->date),
                    'client' => fn($row) => $row->client?->name ?? '-',
                    'attention_name' => fn($row) => $row->attention_name ?? '-',
                    'job_description' => fn($row) => $row->job_description ?? '-',
                    'company' => fn($row) => $row->company?->name ?? '-',
                    'status' => function($row) {
                        return $row->status ? 'Aktif' : 'Tidak Aktif';
                    },
                    'uploaded_by' => fn($row) => $row->uploadedBy?->name ?? '-',
                    'modified_by' => fn($row) => $row->modifiedBy?->name ?? '-',
                    'action' => function($row) {
                        $edit = '<a href="'.route('quotations.edit', $row->id).'" class="btn btn-sm btn-warning">Edit</a>';
                        $delete = '<form method="POST" action="'.route('quotations.destroy', $row->id).'" style="display:inline-block" onsubmit="return confirm(\'Hapus quotation ini?\');">'
                            .csrf_field().method_field('DELETE').'<button class="btn btn-sm btn-danger">Hapus</button></form>';
                        return $edit.' '.$delete;
                    },
                ],
            ]);
        }

        return view('pages.quotations.index');
    }

    public function create()
    {
        $clientOptions = Client::orderBy('name')->pluck('name', 'id')->toArray();
        $companyOptions = Company::orderBy('name')->pluck('name', 'id')->toArray();

        return view('pages.quotations.create', compact('clientOptions', 'companyOptions'));
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules);
        $data['uploaded_by'] = auth()->id();

        Quotation::create($data);

        return redirect()->route('quotations.index')->with('success', 'Quotation created successfully.');
    }

    public function edit($id)
    {
        $quotation = Quotation::findOrFail($id);
        $clientOptions = Client::orderBy('name')->pluck('name', 'id')->toArray();
        $companyOptions = Company::orderBy('name')->pluck('name', 'id')->toArray();

        return view('pages.quotations.edit', compact('quotation', 'clientOptions', 'companyOptions'));
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate($this->rules);
        $data['modified_by'] = auth()->id();

        Quotation::findOrFail($id)->update($data);

        return redirect()->route('quotations.index')->with('success', 'Quotation updated successfully.');
    }

    public function destroy($id)
    {
        Quotation::findOrFail($id)->delete();

        return redirect()->route('quotations.index')->with('success', 'Quotation deleted successfully.');
    }
}