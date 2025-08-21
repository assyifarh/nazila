<!-- Edit Purchase Modal -->
<div class="modal fade" id="editPurchaseModal-{{ $purchase->purchase_id }}" tabindex="-1" aria-labelledby="editPurchaseModalLabel-{{ $purchase->purchase_id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <!-- Header Modal -->
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title" id="editPurchaseModalLabel-{{ $purchase->purchase_id }}">Edit Purchase</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <!-- Body Modal -->
            <div class="modal-body">
                <form method="POST" action="{{ route('purchases.update', $purchase->purchase_id) }}">
                    @csrf
                    @method('PUT')

                    {{-- Purchase Date --}}
                    <div class="mb-3">
                        <label for="purchase_date-{{ $purchase->purchase_id }}" class="form-label">Purchase Date</label>
                        <input
                            type="datetime-local"
                            id="purchase_date-{{ $purchase->purchase_id }}"
                            name="purchase_date"
                            class="form-control @error('purchase_date') is-invalid @enderror"
                            value="{{ old('purchase_date', $purchase->purchase_date ? \Carbon\Carbon::parse($purchase->purchase_date)->format('Y-m-d\TH:i') : '') }}"
                        >
                        @error('purchase_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Supplier Name --}}
                    <div class="mb-3">
                        <label for="supplier_name-{{ $purchase->purchase_id }}" class="form-label">Supplier Name</label>
                        <input
                            type="text"
                            id="supplier_name-{{ $purchase->purchase_id }}"
                            name="supplier_name"
                            class="form-control @error('supplier_name') is-invalid @enderror"
                            value="{{ old('supplier_name', $purchase->supplier_name) }}"
                            maxlength="100"
                        >
                        @error('supplier_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Total Amount --}}
                    <div class="mb-3">
                        <label for="total_amount-{{ $purchase->purchase_id }}" class="form-label">Total Amount</label>
                        <input
                            type="number"
                            step="0.01"
                            id="total_amount-{{ $purchase->purchase_id }}"
                            name="total_amount"
                            class="form-control @error('total_amount') is-invalid @enderror"
                            value="{{ old('total_amount', $purchase->total_amount) }}"
                        >
                        @error('total_amount')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Note --}}
                    <div class="mb-3">
                        <label for="note-{{ $purchase->purchase_id }}" class="form-label">Note</label>
                        <textarea
                            id="note-{{ $purchase->purchase_id }}"
                            name="note"
                            class="form-control @error('note') is-invalid @enderror"
                            rows="3"
                        >{{ old('note', $purchase->note) }}</textarea>
                        @error('note')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Footer Modal -->
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update Purchase</button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
