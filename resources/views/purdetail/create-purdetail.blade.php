<!-- Modal Create Purchase Detail -->
<div class="modal fade" id="createPurchaseDetailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Add Purchase Detail</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <form method="POST" action="{{ route('purchasedetail.store') }}">
                    @csrf

                    {{-- Purchase --}}
                    <div class="mb-3">
                        <label for="purchase_id" class="form-label">Purchase</label>
                        <select
                            id="purchase_id"
                            name="purchase_id"
                            class="form-select @error('purchase_id') is-invalid @enderror"
                            required>
                            <option value="">-- Select Purchase --</option>
                            @foreach($purchases as $purchase)
                                <option value="{{ $purchase->purchase_id }}"
                                    {{ old('purchase_id') == $purchase->purchase_id ? 'selected' : '' }}>
                                     {{ $purchase->supplier_name }}
                                </option>
                            @endforeach
                        </select>
                        @error('purchase_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Product --}}
                    <div class="mb-3">
                        <label for="product_id" class="form-label">Product</label>
                        <select
                            id="product_id"
                            name="product_id"
                            class="form-select @error('product_id') is-invalid @enderror"
                            required>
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

                    {{-- Quantity --}}
                    <div class="mb-3">
                        <label for="quantity" class="form-label">Quantity</label>
                        <input
                            type="number"
                            id="quantity"
                            name="quantity"
                            min="1"
                            class="form-control @error('quantity') is-invalid @enderror"
                            value="{{ old('quantity', 1) }}"
                            required
                        >
                        @error('quantity')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Price --}}
                    <div class="mb-3">
                        <label for="price" class="form-label">Price</label>
                        <input
                            type="number"
                            step="0.01"
                            id="price"
                            name="price"
                            class="form-control @error('price') is-invalid @enderror"
                            value="{{ old('price', 0) }}"
                            required
                        >
                        @error('price')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Buttons --}}
                    <div class="d-flex justify-content-end">
                        <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Add Detail</button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
