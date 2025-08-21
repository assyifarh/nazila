<!-- Create Category Modal -->
<div class="modal fade" id="createCategoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content"><!-- Harus modal-content -->

            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Add Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <form method="POST" action="{{ route('categories.store') }}">
                    @csrf

                    <!-- Category Name -->
                    <div class="mb-3">
                        <label for="category_name" class="form-label">Category Name</label>
                        <input
                            type="text"
                            id="category_name"
                            name="category_name"
                            class="form-control @error('category_name') is-invalid @enderror"
                            maxlength="100"
                            placeholder="Enter category name"
                            value="{{ old('category_name') }}"
                            required
                        >
                        @error('category_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Buttons -->
                    <div class="d-flex justify-content-end">
                        <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save Category</button>
                    </div>

                </form>
            </div>

        </div>
    </div>
</div>
