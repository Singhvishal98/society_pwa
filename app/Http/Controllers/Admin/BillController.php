<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BillController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    protected $billService;

    public function __construct(\App\Services\BillService $billService)
    {
        $this->billService = $billService;
    }

    public function index()
    {
        $bills = \App\Models\Bill::with(['flat.wing.society', 'flat.user'])->latest()->paginate(15);
        
        // Optionally run late fees check when admin visits bills page
        $this->billService->applyLateFees();
        
        return view('admin.bills.index', compact('bills'));
    }

    public function create()
    {
        $flats = \App\Models\Flat::with(['wing.society', 'user'])->get();
        return view('admin.bills.create', compact('flats'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'billing_month' => 'required|date',
            'due_date' => 'required|date|after_or_equal:billing_month',
            'maintenance' => 'required|numeric|min:0',
            'water' => 'required|numeric|min:0',
            'lift' => 'required|numeric|min:0',
            'security' => 'required|numeric|min:0',
            'sinking_fund' => 'required|numeric|min:0',
            'light_bills' => 'nullable|array',
            'light_bills.*' => 'nullable|numeric|min:0',
            'documents' => 'nullable|array',
            'documents.*' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        $billingMonth = \Carbon\Carbon::parse($request->billing_month)->startOfMonth();
        $dueDate = \Carbon\Carbon::parse($request->due_date);

        $defaultItems = [
            ['name' => 'Maintenance Charges', 'amount' => $request->maintenance],
            ['name' => 'Water Charges', 'amount' => $request->water],
            ['name' => 'Lift Charges', 'amount' => $request->lift],
            ['name' => 'Security Charges', 'amount' => $request->security],
            ['name' => 'Sinking Fund', 'amount' => $request->sinking_fund],
        ];

        $flatSpecificItems = [];
        if ($request->has('light_bills')) {
            foreach ($request->light_bills as $flatId => $lightAmount) {
                if (!empty($lightAmount) && $lightAmount > 0) {
                    $flatSpecificItems[$flatId] = [
                        'charges' => ['Light Bill' => $lightAmount]
                    ];
                }
            }
        }

        if ($request->hasFile('documents')) {
            foreach ($request->file('documents') as $flatId => $file) {
                if ($file) {
                    $path = $file->store('bill_documents', 'public');
                    if (!isset($flatSpecificItems[$flatId])) {
                        $flatSpecificItems[$flatId] = [];
                    }
                    $flatSpecificItems[$flatId]['document_path'] = $path;
                }
            }
        }

        $generated = $this->billService->generateMonthlyBills($billingMonth, $dueDate, $defaultItems, $flatSpecificItems);

        return redirect()->route('admin.bills.index')->with('success', 'Generated ' . $generated . ' new bills for ' . $billingMonth->format('M Y') . '.');
    }

    public function show(\App\Models\Bill $bill)
    {
        $bill->load(['flat.wing.society', 'flat.user', 'billItems', 'payments']);
        return view('admin.bills.show', compact('bill'));
    }

    public function edit(\App\Models\Bill $bill)
    {
        // Simple edit status form
        return view('admin.bills.edit', compact('bill'));
    }

    public function update(Request $request, \App\Models\Bill $bill)
    {
        $request->validate([
            'status' => 'required|in:Unpaid,Partially Paid,Paid',
            'document' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120', // 5MB Max
        ]);
        
        $data = ['status' => $request->status];

        if ($request->hasFile('document')) {
            // Delete old document if exists
            if ($bill->document_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($bill->document_path)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($bill->document_path);
            }

            $path = $request->file('document')->store('bill_documents', 'public');
            $data['document_path'] = $path;
        }

        $bill->update($data);

        return redirect()->route('admin.bills.show', $bill)->with('success', 'Bill updated successfully.');
    }

    public function destroy(\App\Models\Bill $bill)
    {
        $bill->delete();
        return redirect()->route('admin.bills.index')->with('success', 'Bill deleted successfully.');
    }

    public function exportPdf(\App\Models\Bill $bill)
    {
        $bill->load(['flat.wing.society', 'flat.user', 'billItems']);
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.bills.pdf', compact('bill'));
        return $pdf->download('bill-' . $bill->billing_month->format('M-Y') . '-flat-' . $bill->flat->flat_number . '.pdf');
    }

    public function addItem(Request $request, \App\Models\Bill $bill)
    {
        $request->validate([
            'item_name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0'
        ]);

        \App\Models\BillItem::create([
            'bill_id' => $bill->id,
            'item_name' => $request->item_name,
            'amount' => $request->amount
        ]);

        $bill->update(['total_amount' => $bill->total_amount + $request->amount]);

        return back()->with('success', 'Item successfully attached to the bill.');
    }

    public function destroyItem(\App\Models\Bill $bill, \App\Models\BillItem $item)
    {
        if ($item->bill_id !== $bill->id) {
            abort(403);
        }

        $amount = $item->amount;
        $item->delete();
        $bill->update(['total_amount' => $bill->total_amount - $amount]);

        return back()->with('success', 'Item removed from the bill.');
    }
}
