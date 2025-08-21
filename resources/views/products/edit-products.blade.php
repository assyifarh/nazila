<!-- Edit Modal -->
<div class="modal fade" id="editProductModal-{{ $product->product_id }}" tabindex="-1" aria-labelledby="editProductModalLabel-{{ $product->product_id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <!-- Header Modal -->
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title" id="editProductModalLabel-{{ $product->product_id }}">Edit Product</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <!-- Body Modal -->
            <div class="modal-body">
                <form method="POST" action="{{ route('products.update', $product->product_id) }}">
                    @csrf
                    @method('PUT')

                    {{-- Category --}}
                    <div class="mb-3">
                        <label for="category_id-{{ $product->product_id }}" class="form-label">Category</label>
                        <select
                            id="category_id-{{ $product->product_id }}"
                            name="category_id"
                            class="form-select @error('category_id') is-invalid @enderror"
                            required>
                            <option value="">-- Select Category --</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->category_id }}"
                                    {{ old('category_id', $product->category_id) == $category->category_id ? 'selected' : '' }}>
                                    {{ $category->category_name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Product Name --}}
                    <div class="mb-3">
                        <label for="product_name-{{ $product->product_id }}" class="form-label">Product Name</label>
                        <input
                            type="text"
                            id="product_name-{{ $product->product_id }}"
                            name="product_name"
                            class="form-control @error('product_name') is-invalid @enderror"
                            value="{{ old('product_name', $product->product_name) }}"
                            required
                        >
                        @error('product_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Stock --}}
                    <div class="mb-3">
                        <label for="stock-{{ $product->product_id }}" class="form-label">Stock</label>
                        <input
                            type="number"
                            id="stock-{{ $product->product_id }}"
                            name="stock"
                            min="0"
                            class="form-control @error('stock') is-invalid @enderror"
                            value="{{ old('stock', $product->stock ?? 0) }}"
                            required
                        >
                        @error('stock')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Purchase Price --}}
                    <div class="mb-3">
                        <label for="purchase_price-{{ $product->product_id }}" class="form-label">Purchase Price</label>
                        <input
                            type="number"
                            step="0.01"
                            id="purchase_price-{{ $product->product_id }}"
                            name="purchase_price"
                            class="form-control @error('purchase_price') is-invalid @enderror"
                            value="{{ old('purchase_price', $product->purchase_price) }}"
                            required
                        >
                        @error('purchase_price')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Selling Price --}}
                    <div class="mb-3">
                        <label for="selling_price-{{ $product->product_id }}" class="form-label">Selling Price</label>
                        <input
                            type="number"
                            step="0.01"
                            id="selling_price-{{ $product->product_id }}"
                            name="selling_price"
                            class="form-control @error('selling_price') is-invalid @enderror"
                            value="{{ old('selling_price', $product->selling_price) }}"
                            required
                        >
                        @error('selling_price')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Wholesale Price --}}
                    <div class="mb-3">
                        <label for="wholesale_price-{{ $product->product_id }}" class="form-label">Wholesale Price</label>
                        <input
                            type="number"
                            step="0.01"
                            id="wholesale_price-{{ $product->product_id }}"
                            name="wholesale_price"
                            class="form-control @error('wholesale_price') is-invalid @enderror"
                            value="{{ old('wholesale_price', $product->wholesale_price) }}"
                        >
                        @error('wholesale_price')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Wholesale Min Quantity --}}
                    <div class="mb-3">
                        <label for="wholesale_min_quantity-{{ $product->product_id }}" class="form-label">Wholesale Min Quantity</label>
                        <input
                            type="number"
                            id="wholesale_min_quantity-{{ $product->product_id }}"
                            name="wholesale_min_quantity"
                            min="0"
                            class="form-control @error('wholesale_min_quantity') is-invalid @enderror"
                            value="{{ old('wholesale_min_quantity', $product->wholesale_min_quantity ?? 0) }}"
                        >
                        @error('wholesale_min_quantity')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Footer Modal -->
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update Product</button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
