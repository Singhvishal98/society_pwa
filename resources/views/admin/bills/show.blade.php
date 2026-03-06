@extends('admin.layouts.app')

@section('title', 'Bill Details')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Invoice #{{ $bill->id }}</h5>
                <div>
                    <span class="badge {{ $bill->status == 'Paid' ? 'bg-success' : ($bill->status == 'Partially Paid' ? 'bg-warning' : 'bg-danger') }} me-2">{{ $bill->status }}</span>
                    <a href="{{ route('admin.bills.pdf', $bill) }}" class="btn btn-sm btn-outline-dark"><i class="bi bi-file-earmark-pdf"></i> Download PDF</a>
                </div>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-sm-6">
                        <h6 class="mb-3">To:</h6>
                        <div>
                            <strong>{{ $bill->flat->user ? $bill->flat->user->name : 'Unassigned' }}</strong>
                        </div>
                        @if($bill->flat->user)
                        <div>{{ $bill->flat->user->email }}</div>
                        @endif
                        <div>{{ $bill->flat->wing->society->name ?? '' }}</div>
                        <div>Wing {{ $bill->flat->wing->name ?? '' }}, Flat {{ $bill->flat->flat_number }}</div>
                    </div>
                    <div class="col-sm-6 text-sm-end mt-4 mt-sm-0">
                        <h6 class="mb-3">Details:</h6>
                        <div><strong>Billing Month:</strong> {{ $bill->billing_month->format('M Y') }}</div>
                        <div><strong>Due Date:</strong> {{ $bill->due_date->format('d M Y') }}</div>
                        <div><strong>Generated On:</strong> {{ $bill->created_at->format('d M Y') }}</div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>Item Description</th>
                                <th class="text-end">Amount (₹)</th>
                                @if($bill->status !== 'Paid')
                                    <th class="text-end" style="width: 50px;"></th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($bill->billItems as $item)
                            <tr>
                                <td>{{ $item->item_name }}</td>
                                <td class="text-end">{{ number_format($item->amount, 2) }}</td>
                                @if($bill->status !== 'Paid')
                                <td class="text-end">
                                    <form action="{{ route('admin.bills.items.destroy', [$bill, $item]) }}" method="POST" class="d-inline" onsubmit="return confirm('Remove this item?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-link text-danger p-0"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                                @endif
                            </tr>
                            @endforeach
                            <tr>
                                <td class="text-end text-bold"><strong>Total Amount</strong></td>
                                <td class="text-end text-bold"><strong>₹{{ number_format($bill->total_amount, 2) }}</strong></td>
                                @if($bill->status !== 'Paid')
                                <td></td>
                                @endif
                            </tr>
                        </tbody>
                    </table>
                </div>

                @if($bill->status !== 'Paid')
                <div class="mt-4 border-top pt-4">
                    <h6 class="mb-3"><i class="bi bi-plus-circle text-success me-1"></i> Add Bill Item (e.g. Light Bill)</h6>
                    <form action="{{ route('admin.bills.items.store', $bill) }}" method="POST" class="row g-2 align-items-center">
                        @csrf
                        <div class="col-md-5">
                            <input type="text" class="form-control form-control-sm" name="item_name" placeholder="Item Name" required>
                        </div>
                        <div class="col-md-4">
                            <div class="input-group input-group-sm">
                                <span class="input-group-text">₹</span>
                                <input type="number" step="0.01" class="form-control" name="amount" placeholder="Amount" required>
                            </div>
                        </div>
                        <div class="col-md-3 text-md-end mt-3 mt-md-0">
                            <button type="submit" class="btn btn-sm btn-success w-100">Attach</button>
                        </div>
                    </form>
                </div>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">Manage Bill</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.bills.update', $bill) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Payment Status</label>
                        <select name="status" class="form-select">
                            <option value="Unpaid" {{ $bill->status == 'Unpaid' ? 'selected' : '' }}>Unpaid</option>
                            <option value="Partially Paid" {{ $bill->status == 'Partially Paid' ? 'selected' : '' }}>Partially Paid</option>
                            <option value="Paid" {{ $bill->status == 'Paid' ? 'selected' : '' }}>Paid</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Attach External Bill Document</label>
                        @if($bill->document_path)
                            <div class="mb-2">
                                <a href="{{ $bill->document_url }}" target="_blank" class="btn btn-sm btn-outline-info"><i class="bi bi-file-earmark-text"></i> View Current Document</a>
                            </div>
                        @endif
                        <input class="form-control form-control-sm" type="file" name="document" accept=".pdf,.jpg,.jpeg,.png">
                        <div class="form-text text-muted" style="font-size: 0.75rem;">Upload electricity bill, water receipt, or any supporting PDF/image (Max 5MB).</div>
                        @error('document')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Update Bill</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
