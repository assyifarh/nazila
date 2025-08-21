<!-- Modal Create Purchase -->
<div class="modal fade" id="createPurchaseModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Add Purchase</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form method="POST" action="{{ route('purchases.store') }}">
                    @csrf

                    {{-- Purchase Date --}}
                    <div class="mb-3">
                        <label for="purchase_date" class="form-label">Purchase Date</label>
                        <input type="datetime-local" id="purchase_date" name="purchase_date"
                            class="form-control @error('purchase_date') is-invalid @enderror"
                            value="{{ old('purchase_date') }}">
                        @error('purchase_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    {{-- Supplier Name --}}
                    <div class="mb-3">
                        <label for="supplier_name" class="form-label">Supplier Name</label>
                        <input type="text" id="supplier_name" name="supplier_name"
                            class="form-control @error('supplier_name') is-invalid @enderror"
                            value="{{ old('supplier_name') }}" maxlength="100">
                        @error('supplier_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    {{-- Total Amount --}}
                    <div class="mb-3">
                        <label for="total_amount" class="form-label">Total Amount</label>
                        <input type="number" step="0.01" id="total_amount" name="total_amount"
                            class="form-control @error('total_amount') is-invalid @enderror"
                            value="{{ old('total_amount') }}">
                        @error('total_amount') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    {{-- Note --}}
                    <div class="mb-3">
                        <label for="note" class="form-label">Note</label>
                        <textarea id="note" name="note"
                            class="form-control @error('note') is-invalid @enderror"
                            rows="3">{{ old('note') }}</textarea>
                        @error('note') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Add Purchase</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
