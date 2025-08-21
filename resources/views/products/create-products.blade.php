<!-- Modal Create Product -->
<div class="modal fade" id="createProductModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Add Product</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form method="POST" action="{{ route('products.store') }}">
                    @csrf

                    {{-- Category --}}
                    <div class="mb-3">
                        <label for="category_id" class="form-label">Category</label>
                        <select
                            id="category_id"
                            name="category_id"
                            class="form-select @error('category_id') is-invalid @enderror">
                            <option value="">-- Select Category --</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->category_id }}"
                                    {{ old('category_id') == $category->category_id ? 'selected' : '' }}>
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
                        <label for="product_name" class="form-label">Product Name</label>
                        <input
                            type="text"
                            id="product_name"
                            name="product_name"
                            class="form-control @error('product_name') is-invalid @enderror"
                            value="{{ old('product_name') }}"
                            required
                        >
                        @error('product_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Stock --}}
                    <div class="mb-3">
                        <label for="stock" class="form-label">Stock</label>
                        <input
                            type="number"
                            id="stock"
                            name="stock"
                            min="0"
                            class="form-control @error('stock') is-invalid @enderror"
                            value="{{ old('stock', 0) }}"
                        >
                        @error('stock')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Purchase Price --}}
                    <div class="mb-3">
                        <label for="purchase_price" class="form-label">Purchase Price</label>
                        <input
                            type="number"
                            step="0.01"
                            id="purchase_price"
                            name="purchase_price"
                            class="form-control @error('purchase_price') is-invalid @enderror"
                            value="{{ old('purchase_price', 0) }}"
                        >
                        @error('purchase_price')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Selling Price --}}
                    <div class="mb-3">
                        <label for="selling_price" class="form-label">Selling Price</label>
                        <input
                            type="number"
                            step="0.01"
                            id="selling_price"
                            name="selling_price"
                            class="form-control @error('selling_price') is-invalid @enderror"
                            value="{{ old('selling_price', 0) }}"
                        >
                        @error('selling_price')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Wholesale Price --}}
                    <div class="mb-3">
                        <label for="wholesale_price" class="form-label">Wholesale Price</label>
                        <input
                            type="number"
                            step="0.01"
                            id="wholesale_price"
                            name="wholesale_price"
                            class="form-control @error('wholesale_price') is-invalid @enderror"
                            value="{{ old('wholesale_price', 0) }}"
                            required
                        >
                        @error('wholesale_price')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Wholesale Min Quantity --}}
                    <div class="mb-3">
                        <label for="wholesale_min_quantity" class="form-label">Wholesale Min Quantity</label>
                        <input
                            type="number"
                            id="wholesale_min_quantity"
                            name="wholesale_min_quantity"
                            min="1"
                            class="form-control @error('wholesale_min_quantity') is-invalid @enderror"
                            value="{{ old('wholesale_min_quantity', 1) }}"
                            required
                        >
                        @error('wholesale_min_quantity')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Add Product</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
