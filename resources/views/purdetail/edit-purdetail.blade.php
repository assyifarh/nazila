<!-- Edit Purchase Detail Modal -->
<div class="modal fade" id="editPurchaseDetailModal-{{ $detail->detail_id }}" tabindex="-1" aria-labelledby="editPurchaseDetailModalLabel-{{ $detail->detail_id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <!-- Header Modal -->
            <div class="modal-header">
                <h5 class="modal-title" id="editPurchaseDetailModalLabel-{{ $detail->detail_id }}">
                    Edit Purchase Detail
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <!-- Body Modal -->
            <div class="modal-body">
                <form method="POST" action="{{ route('purchasedetail.update', $detail->detail_id) }}">
                    @csrf
                    @method('PUT')

                    {{-- Purchase --}}
                    <div class="mb-3">
                        <label for="purchase_id-{{ $detail->detail_id }}" class="form-label">Purchase</label>
                        <select id="purchase_id-{{ $detail->detail_id }}" name="purchase_id" class="form-select" required>
                            <option value="">-- Select Purchase --</option>
                            @foreach($purchases as $purchase)
                                <option value="{{ $purchase->purchase_id }}"
                                    {{ old('purchase_id', $detail->purchase_id) == $purchase->purchase_id ? 'selected' : '' }}>
                                    Purchase #{{ $purchase->purchase_id }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Product --}}
                    <div class="mb-3">
                        <label for="product_id-{{ $detail->detail_id }}" class="form-label">Product</label>
                        <select id="product_id-{{ $detail->detail_id }}" name="product_id" class="form-select" required>
                            <option value="">-- Select Product --</option>
                            @foreach($products as $product)
                                <option value="{{ $product->product_id }}"
                                    {{ old('product_id', $detail->product_id) == $product->product_id ? 'selected' : '' }}>
                                    {{ $product->product_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Quantity --}}
                    <div class="mb-3">
                        <label for="quantity-{{ $detail->detail_id }}" class="form-label">Quantity</label>
                        <input type="number" id="quantity-{{ $detail->detail_id }}" name="quantity" min="1" class="form-control" value="{{ old('quantity', $detail->quantity) }}" required>
                    </div>

                    {{-- Unit Price --}}
                    <div class="mb-3">
                        <label for="price-{{ $detail->detail_id }}" class="form-label">Unit Price</label>
                        <input type="number" step="0.01" id="price-{{ $detail->detail_id }}" name="price" class="form-control" value="{{ old('price', $detail->price) }}" required>
                    </div>

                    {{-- Subtotal --}}
                    <div class="mb-3">
                        <label for="subtotal-{{ $detail->detail_id }}" class="form-label">Subtotal</label>
                        <input type="number" step="0.01" id="subtotal-{{ $detail->detail_id }}" name="subtotal" class="form-control" value="{{ old('subtotal', $detail->subtotal) }}" readonly>
                    </div>

                    <!-- Footer Modal -->
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update Purchase Detail</button>
                    </div>

                </form>
            </div>

        </div>
    </div>
</div>
