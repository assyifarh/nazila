@extends('layouts.main')

@section('content')
<div class="container mt-5">
    <div class="card shadow-sm rounded-2xl">
        <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white">
            <h3 class="mb-0"><i class="bi bi-receipt me-2"></i> Sales Details #{{ $sale->sale_id }}</h3>
            <div>
                <a href="{{ route('sales.index') }}" class="btn btn-light btn-sm me-2">
                    <i class="bi bi-arrow-left"></i> Back
                </a>
                {{-- <a href="{{ route('sales.edit', $sale->sale_id) }}" class="btn btn-warning btn-sm">
                    <i class="bi bi-pencil-square"></i> Edit
                </a> --}}
            </div>
        </div>

        <div class="card-body">
            <div class="row g-3">

                {{-- Sale ID --}}
                <div class="col-md-4">
                    <div class="p-3 bg-light rounded-3">
                        <h6 class="text-muted">Sale ID</h6>
                        <p class="mb-0">{{ $sale->sale_id ?? '-' }}</p>
                    </div>
                </div>

                {{-- Customer --}}
                <div class="col-md-4">
                    <div class="p-3 bg-light rounded-3">
                        <h6 class="text-muted">Customer</h6>
                        <p class="mb-0">{{ optional($sale->customer)->name ?? '-' }}</p>
                    </div>
                </div>

                {{-- User --}}
                <div class="col-md-4">
                    <div class="p-3 bg-light rounded-3">
                        <h6 class="text-muted">User</h6>
                        <p class="mb-0">{{ optional($sale->user)->username ?? '-' }}</p>
                    </div>
                </div>

                {{-- Sale Date --}}
                <div class="col-md-4">
                    <div class="p-3 bg-light rounded-3">
                        <h6 class="text-muted">Sale Date</h6>
                        <p class="mb-0">{{ $sale->date ? \Carbon\Carbon::parse($sale->date)->format('d M Y') : '-' }}</p>
                    </div>
                </div>

                {{-- Total Amount --}}
                <div class="col-md-4">
                    <div class="p-3 bg-light rounded-3">
                        <h6 class="text-muted">Total Amount</h6>
                        <p class="mb-0">{{ $sale->total ? number_format($sale->total, 0, ',', '.') : '-' }}</p>
                    </div>
                </div>

                {{-- Paid Amount --}}
                <div class="col-md-4">
                    <div class="p-3 bg-light rounded-3">
                        <h6 class="text-muted">Paid Amount</h6>
                        <p class="mb-0">{{ $sale->paid_amount ? number_format($sale->paid_amount, 0, ',', '.') : '-' }}</p>
                    </div>
                </div>

                {{-- Payment Status --}}
                @php
                    $paymentBadge = [
                        'paid' => 'bg-success',
                        'partial' => 'bg-warning',
                        'unpaid' => 'bg-danger'
                    ];
                @endphp
                <div class="col-md-4">
                    <div class="p-3 bg-light rounded-3">
                        <h6 class="text-muted">Payment Status</h6>
                        <span class="badge {{ $paymentBadge[$sale->payment_status] ?? 'bg-secondary' }}">
                            {{ ucfirst($sale->payment_status ?? '-') }}
                        </span>
                    </div>
                </div>

                {{-- Due Date --}}
                <div class="col-md-4">
                    <div class="p-3 bg-light rounded-3">
                        <h6 class="text-muted">Due Date</h6>
                        <p class="mb-0">{{ $sale->due_date ? \Carbon\Carbon::parse($sale->due_date)->format('d M Y') : '-' }}</p>
                    </div>
                </div>

                {{-- Sale Type --}}
                <div class="col-md-4">
                    <div class="p-3 bg-light rounded-3">
                        <h6 class="text-muted">Sale Type</h6>
                        <p class="mb-0">{{ ucfirst($sale->sale_type ?? '-') }}</p>
                    </div>
                </div>

                {{-- Payment Method --}}
                <div class="col-md-4">
                    <div class="p-3 bg-light rounded-3">
                        <h6 class="text-muted">Payment Method</h6>
                        <p class="mb-0">{{ ucfirst($sale->payment_method ?? '-') }}</p>
                    </div>
                </div>

                {{-- Note --}}
                <div class="col-8">
                    <div class="p-3 bg-light rounded-3">
                        <h6 class="text-muted">Note</h6>
                        <p class="mb-0">{{ $sale->note ?? '-' }}</p>
                    </div>
                </div>

                {{-- Created At --}}
                <div class="col-md-6">
                    <div class="p-3 bg-light rounded-3">
                        <h6 class="text-muted">Created At</h6>
                        <p class="mb-0">{{ $sale->created_at ? $sale->created_at->format('d M Y, H:i') : '-' }}</p>
                    </div>
                </div>

                {{-- Updated At --}}
                <div class="col-md-6">
                    <div class="p-3 bg-light rounded-3">
                        <h6 class="text-muted">Updated At</h6>
                        <p class="mb-0">{{ $sale->updated_at ? $sale->updated_at->format('d M Y, H:i') : '-' }}</p>
                    </div>
                </div>

            </div>

            {{-- Sale Items --}}
            <div class="mt-4">
                <h5>Sale Items</h5>
                <div class="table-responsive">
                    <table class="table table-hover table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Product</th>
                                <th>Qty</th>
                                <th>Unit Price</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($sale->saleDetails as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ optional($item->product)->product_name ?? '-' }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td>{{ number_format($item->price, 0, ',', '.') }}</td>
                                <td>{{ number_format($item->quantity * $item->price, 0, ',', '.') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">No items found</td>
                            </tr>
                            @endforelse
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="4" class="text-end">Total</th>
                                <th>{{ number_format($sale->total, 0, ',', '.') }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
