<!-- Edit Stock Log Modal -->
<div class="modal fade" id="editStockLogModal-{{ $log->log_id }}" tabindex="-1" aria-labelledby="editStockLogModalLabel-{{ $log->log_id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <!-- Header Modal -->
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title" id="editStockLogModalLabel-{{ $log->log_id }}">Edit Stock Log</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <!-- Body Modal -->
            <div class="modal-body">
                <form method="POST" action="{{ route('stocklogs.update', $log->log_id) }}">
                    @csrf
                    @method('PUT')

                    {{-- Product --}}
                    <div class="mb-3">
                        <label for="product_id-{{ $log->log_id }}" class="form-label">Product</label>
                        <select
                            id="product_id-{{ $log->log_id }}"
                            name="product_id"
                            class="form-select @error('product_id') is-invalid @enderror"
                            required>
                            <option value="">-- Select Product --</option>
                            @foreach($products as $product)
                                <option value="{{ $product->product_id }}"
                                    {{ old('product_id', $log->product_id) == $product->product_id ? 'selected' : '' }}>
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
                        <label for="change_type-{{ $log->log_id }}" class="form-label">Change Type</label>
                        <select
                            id="change_type-{{ $log->log_id }}"
                            name="change_type"
                            class="form-select @error('change_type') is-invalid @enderror"
                            required>
                            <option value="">-- Select Type --</option>
                            <option value="purchase" {{ old('change_type', $log->change_type)=='purchase' ? 'selected' : '' }}>Purchase</option>
                            <option value="sale" {{ old('change_type', $log->change_type)=='sale' ? 'selected' : '' }}>Sale</option>
                            <option value="return" {{ old('change_type', $log->change_type)=='return' ? 'selected' : '' }}>Return</option>
                            <option value="adjustment" {{ old('change_type', $log->change_type)=='adjustment' ? 'selected' : '' }}>Adjustment</option>
                        </select>
                        @error('change_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Quantity Change --}}
                    <div class="mb-3">
                        <label for="quantity_change-{{ $log->log_id }}" class="form-label">Quantity Change</label>
                        <input
                            type="number"
                            id="quantity_change-{{ $log->log_id }}"
                            name="quantity_change"
                            min="1"
                            class="form-control @error('quantity_change') is-invalid @enderror"
                            value="{{ old('quantity_change', abs($log->quantity_change)) }}"
                            required>
                        @error('quantity_change')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Date --}}
                    <div class="mb-3">
                        <label for="date-{{ $log->log_id }}" class="form-label">Date</label>
                        <input
                            type="datetime-local"
                            id="date-{{ $log->log_id }}"
                            name="date"
                            class="form-control @error('date') is-invalid @enderror"
                            value="{{ old('date', $log->date ? $log->date->format('Y-m-d\TH:i') : now()->format('Y-m-d\TH:i')) }}">
                        @error('date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Note --}}
                    <div class="mb-3">
                        <label for="note-{{ $log->log_id }}" class="form-label">Note</label>
                        <textarea
                            id="note-{{ $log->log_id }}"
                            name="note"
                            class="form-control @error('note') is-invalid @enderror"
                            rows="3">{{ old('note', $log->note) }}</textarea>
                        @error('note')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Footer Modal -->
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-warning">Update Stock Log</button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
