<!-- Modal Create Stock Log -->
<div class="modal fade" id="createStockLogModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Add Stock Log</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form method="POST" action="{{ route('stocklogs.store') }}">
                    @csrf

                    {{-- Product --}}
                    <div class="mb-3">
                        <label for="product_id" class="form-label">Product</label>
                        <select
                            id="product_id"
                            name="product_id"
                            class="form-select @error('product_id') is-invalid @enderror"
                            required autofocus>
                            <option value="">-- Select Product --</option>
                            @foreach($products as $product)
                                <option value="{{ $product->product_id }}"
                                    {{ old('product_id') == $product->product_id ? 'selected' : '' }}>
                                    {{ $product->product_name }}
                                </option>
                            @endforeach
                        </select>
                        @error('product_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Change Type --}}
                    <div class="mb-3">
                        <label for="change_type" class="form-label">Change Type</label>
                        <select
                            id="change_type"
                            name="change_type"
                            class="form-select @error('change_type') is-invalid @enderror"
                            required>
                            <option value="">-- Select Type --</option>
                            <option value="purchase" {{ old('change_type')=='purchase' ? 'selected' : '' }}>Purchase</option>
                            <option value="sale" {{ old('change_type')=='sale' ? 'selected' : '' }}>Sale</option>
                            <option value="adjustment" {{ old('change_type')=='adjustment' ? 'selected' : '' }}>Adjustment</option>
                        </select>
                        @error('change_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Quantity Change --}}
                    <div class="mb-3">
                        <label for="quantity_change" class="form-label">Quantity Change</label>
                        <input
                            type="number"
                            id="quantity_change"
                            name="quantity_change"
                            min="1"
                            class="form-control @error('quantity_change') is-invalid @enderror"
                            value="{{ old('quantity_change', 1) }}"
                            required>
                        @error('quantity_change')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Date --}}
                    <div class="mb-3">
                        <label for="date" class="form-label">Date</label>
                        <input
                            type="datetime-local"
                            id="date"
                            name="date"
                            class="form-control @error('date') is-invalid @enderror"
                            value="{{ old('date', now()->format('Y-m-d\TH:i')) }}">
                        @error('date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Note --}}
                    <div class="mb-3">
                        <label for="note" class="form-label">Note</label>
                        <textarea
                            id="note"
                            name="note"
                            class="form-control @error('note') is-invalid @enderror"
                            rows="3">{{ old('note') }}</textarea>
                        @error('note')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Add Stock Log</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


