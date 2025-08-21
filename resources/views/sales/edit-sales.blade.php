<!-- Edit Sale Modal -->
<div class="modal fade" id="editSaleModal-{{ $sale->sale_id }}" tabindex="-1" aria-labelledby="editSaleModalLabel-{{ $sale->sale_id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <!-- Header Modal -->
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title" id="editSaleModalLabel-{{ $sale->sale_id }}">Edit Sale</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <!-- Body Modal -->
            <div class="modal-body">
                <form method="POST" action="{{ route('sales.update', $sale->sale_id) }}">
                    @csrf
                    @method('PUT')

                    {{-- Customer --}}
                    <div class="mb-3">
                        <label for="customer_id-{{ $sale->sale_id }}" class="form-label">Customer</label>
                        <select id="customer_id-{{ $sale->sale_id }}" name="customer_id" class="form-select @error('customer_id') is-invalid @enderror" required>
                            <option value="">-- Select Customer --</option>
                            @foreach($customers as $customer)
                                <option value="{{ $customer->customer_id }}" {{ (old('customer_id') ?? $sale->customer_id) == $customer->customer_id ? 'selected' : '' }}>
                                    {{ $customer->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('customer_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- User --}}
                    <div class="mb-3">
                        <label for="user_id-{{ $sale->sale_id }}" class="form-label">Sales User</label>
                        <select id="user_id-{{ $sale->sale_id }}" name="user_id" class="form-select @error('user_id') is-invalid @enderror">
                            <option value="">-- Select User --</option>
                            @foreach($users as $user)
                                <option value="{{ $user->user_id }}" {{ (old('user_id') ?? $sale->user_id) == $user->user_id ? 'selected' : '' }}>
                                    {{ $user->username }}
                                </option>
                            @endforeach
                        </select>
                        @error('user_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Date --}}
                    <div class="mb-3">
                        <label for="date-{{ $sale->sale_id }}" class="form-label">Date</label>
                        <input type="date" id="date-{{ $sale->sale_id }}" name="date" class="form-control @error('date') is-invalid @enderror" value="{{ old('date') ?? $sale->date }}">
                        @error('date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Total --}}
                    <div class="mb-3">
                        <label for="total-{{ $sale->sale_id }}" class="form-label">Total</label>
                        <input type="number" step="0.01" id="total-{{ $sale->sale_id }}" name="total" class="form-control @error('total') is-invalid @enderror" value="{{ old('total') ?? $sale->total }}">
                        @error('total')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Payment Status --}}
                    <div class="mb-3">
                        <label for="payment_status-{{ $sale->sale_id }}" class="form-label">Payment Status</label>
                        <select id="payment_status-{{ $sale->sale_id }}" name="payment_status" class="form-select @error('payment_status') is-invalid @enderror">
                            @foreach(['paid','partial','unpaid'] as $status)
                                <option value="{{ $status }}" {{ (old('payment_status') ?? $sale->payment_status) == $status ? 'selected' : '' }}>
                                    {{ ucfirst($status) }}
                                </option>
                            @endforeach
                        </select>
                        @error('payment_status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Paid Amount --}}
                    <div class="mb-3">
                        <label for="paid_amount-{{ $sale->sale_id }}" class="form-label">Paid Amount</label>
                        <input type="number" step="0.01" id="paid_amount-{{ $sale->sale_id }}" name="paid_amount" class="form-control @error('paid_amount') is-invalid @enderror" value="{{ old('paid_amount') ?? $sale->paid_amount }}">
                        @error('paid_amount')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Due Date --}}
                    <div class="mb-3">
                        <label for="due_date-{{ $sale->sale_id }}" class="form-label">Due Date</label>
                        <input type="date" id="due_date-{{ $sale->sale_id }}" name="due_date" class="form-control @error('due_date') is-invalid @enderror" value="{{ old('due_date') ?? $sale->due_date }}">
                        @error('due_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Sale Type --}}
                    <div class="mb-3">
                        <label for="sale_type-{{ $sale->sale_id }}" class="form-label">Sale Type</label>
                        <select id="sale_type-{{ $sale->sale_id }}" name="sale_type" class="form-select @error('sale_type') is-invalid @enderror">
                            @foreach(['eceran','grosir'] as $type)
                                <option value="{{ $type }}" {{ (old('sale_type') ?? $sale->sale_type) == $type ? 'selected' : '' }}>
                                    {{ ucfirst($type) }}
                                </option>
                            @endforeach
                        </select>
                        @error('sale_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Payment Method --}}
                    <div class="mb-3">
                        <label for="payment_method-{{ $sale->sale_id }}" class="form-label">Payment Method</label>
                        <select id="payment_method-{{ $sale->sale_id }}" name="payment_method" class="form-select @error('payment_method') is-invalid @enderror">
                            @foreach(['cash','transfer'] as $method)
                                <option value="{{ $method }}" {{ (old('payment_method') ?? $sale->payment_method) == $method ? 'selected' : '' }}>
                                    {{ ucfirst($method) }}
                                </option>
                            @endforeach
                        </select>
                        @error('payment_method')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Note --}}
                    <div class="mb-3">
                        <label for="note-{{ $sale->sale_id }}" class="form-label">Note</label>
                        <textarea id="note-{{ $sale->sale_id }}" name="note" class="form-control @error('note') is-invalid @enderror">{{ old('note') ?? $sale->note }}</textarea>
                        @error('note')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Footer Modal -->
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update Sale</button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
