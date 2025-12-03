<?php

namespace App\Http\Controllers;

use App\Models\JobOrder;
use Illuminate\Http\Request;
use App\Models\Client;
use App\Models\Quotation;

class JobOrderController extends Controller
{
    public function __construct()
    {
        $this->applyResourcePermissions('job-orders');
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            return JobOrder::datatable(null, [
                'extra_columns' => [
                    'client_name' => fn($row) => $row->client?->name,
                    'quotation_attention' => fn($row) => $row->quotation?->attention_name,
                ],
            ]);
        }

        return view('pages.job-orders.index');
    }

    public function create()
    {
        $clients = Client::orderBy('name')->get();
        $quotations = Quotation::orderBy('created_at', 'desc')->get();
        return view('pages.job-orders.create', compact('clients', 'quotations'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'company_id' => 'nullable|exists:companies,id',
            'contract_type' => 'nullable|string|max:255',
            'client_id' => 'nullable|exists:clients,id',
            'quotation_id' => 'nullable|exists:quotations,id',
            'tax_status' => 'nullable|string|max:255',
            'name' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'spk_number' => 'nullable|string|max:255',
            'spk_date' => 'nullable|date',
            'contract_value' => 'nullable|numeric',
            'payment_method' => 'nullable|string|max:255',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
            'project_status' => 'nullable|string|max:255',
        ]);

        JobOrder::create($request->all());

        return redirect()->route('job-orders.index')->with('success', 'Job Order created successfully.');
    }

    public function show($id)
    {
        $jobOrder = JobOrder::findOrFail($id);
        return view('pages.job-orders.show', compact('jobOrder'));
    }

    public function edit($id)
    {
        $jobOrder = JobOrder::findOrFail($id);
        $clients = Client::orderBy('name')->get();
        $quotations = Quotation::orderBy('created_at', 'desc')->get();
        return view('pages.job-orders.edit', compact('jobOrder', 'clients', 'quotations'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'company_id' => 'nullable|exists:companies,id',
            'contract_type' => 'nullable|string|max:255',
            'client_id' => 'nullable|exists:clients,id',
            'quotation_id' => 'nullable|exists:quotations,id',
            'tax_status' => 'nullable|string|max:255',
            'name' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'spk_number' => 'nullable|string|max:255',
            'spk_date' => 'nullable|date',
            'contract_value' => 'nullable|numeric',
            'payment_method' => 'nullable|string|max:255',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
            'project_status' => 'nullable|string|max:255',
        ]);

        $jobOrder = JobOrder::findOrFail($id);
        $jobOrder->update($request->all());

        return redirect()->route('job-orders.index')->with('success', 'Job Order updated successfully.');
    }

    public function destroy($id)
    {
        $jobOrder = JobOrder::findOrFail($id);
        $jobOrder->delete();
        return redirect()->route('job-orders.index')->with('success', 'Job Order deleted successfully.');
    }
}
