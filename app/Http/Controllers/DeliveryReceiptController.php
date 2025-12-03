<?php

namespace App\Http\Controllers;

use App\Models\DeliveryReceipt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf as PDF;

class DeliveryReceiptController extends Controller
{
    protected array $rules = [
        'description'   => 'nullable|string',
        'received_date' => 'nullable|date',
        'receiver_name' => 'nullable|string|max:255',
        'sender_name'   => 'nullable|string|max:255',
        'status'        => 'required|in:1,2,3,9',
    ];

    public function __construct()
    {
        // optional: align with project's permission system used by Quotation
        if (method_exists($this, 'applyResourcePermissions')) {
            $this->applyResourcePermissions('delivery-receipts');
        }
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

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = DeliveryReceipt::with(['uploadedBy'])->select('delivery_receipts.*');

            return DeliveryReceipt::datatable($query, [
                'extra_columns' => [
                    'received_date' => fn($row) => $this->fmtDate($row->received_date),
                    'receiver_name' => fn($row) => $row->receiver_name ?: '-',
                    'sender_name'   => fn($row) => $row->sender_name ?: '-',
                    'status' => function ($row) {
                        return match ($row->status) {
                            1 => 'Open',
                            2 => 'In Transit',
                            3 => 'Completed',
                            9 => 'Cancelled',
                            default => '-',
                        };
                    },
                    'uploaded_by' => fn($row) => $row->uploadedBy?->name ?? '-',
                    'action' => function ($row) {
                        $edit = '<a href="' . route('delivery-receipts.edit', $row->id) . '" class="btn btn-sm btn-warning">Edit</a>';
                        $pdf  = '<a href="' . route('delivery-receipts.pdf', $row->id) . '" class="btn btn-sm btn-secondary">PDF</a>';
                        $delete = '<form method="POST" action="' . route('delivery-receipts.destroy', $row->id) . '" style="display:inline-block;margin-left:6px" onsubmit="return confirm(\'Delete this receipt?\')">'
                                . csrf_field() . method_field('DELETE')
                                . '<button class="btn btn-sm btn-danger" type="submit">Delete</button></form>';
                        return $edit . ' ' . $pdf . ' ' . $delete;
                    },
                ],
            ]);
        }

        return view('pages.deliveryReceipts.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.deliveryReceipts.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate($this->rules);
        $data['uploaded_by'] = Auth::id();

        DeliveryReceipt::create($data);

        return redirect()->route('delivery-receipts.index')->with('success', 'Delivery Receipt created successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $receipt = DeliveryReceipt::findOrFail($id);
        return view('pages.deliveryReceipts.edit', compact('receipt'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $data = $request->validate($this->rules);
        $data['uploaded_by'] = DeliveryReceipt::findOrFail($id)->uploaded_by; // keep original uploader

        DeliveryReceipt::findOrFail($id)->update($data);

        return redirect()->route('delivery-receipts.index')->with('success', 'Delivery Receipt updated successfully.');
    }

    /**
     * Remove the specified resource from storage (soft delete).
     */
    public function destroy($id)
    {
        DeliveryReceipt::findOrFail($id)->delete();
        return redirect()->route('delivery-receipts.index')->with('success', 'Delivery Receipt deleted successfully.');
    }

    /**
     * Generate and download PDF for a delivery receipt.
     */
    public function downloadPdf($id)
    {
        $receipt = DeliveryReceipt::with('uploadedBy')->findOrFail($id);
        $filename = "DeliveryReceipt-{$receipt->id}.pdf";

        $pdf = PDF::loadView('pdf.delivery_receipt', compact('receipt'))->setPaper('A4', 'portrait');

        return $pdf->download($filename);
    }
}