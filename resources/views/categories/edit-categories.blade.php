<!-- Edit Category Modal -->
<div class="modal fade" id="editCategoryModal-{{ $category->category_id }}" tabindex="-1" aria-labelledby="editCategoryModalLabel-{{ $category->category_id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <!-- Header Modal -->
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title" id="editCategoryModalLabel-{{ $category->category_id }}">Edit Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <!-- Body Modal -->
            <div class="modal-body">
                <form method="POST" action="{{ route('categories.update', $category->category_id) }}">
                    @csrf
                    @method('PUT')

                    {{-- Category Name --}}
                    <div class="mb-3">
                        <label for="category_name-{{ $category->category_id }}" class="form-label">Category Name</label>
                        <input
                            type="text"
                            id="category_name-{{ $category->category_id }}"
                            name="category_name"
                            class="form-control @error('category_name') is-invalid @enderror"
                            maxlength="100"
                            placeholder="Enter category name"
                            value="{{ old('category_name', $category->category_name) }}"
                            required
                        >
                        @error('category_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Footer Modal -->
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update Category</button>
                    </div>

                </form>
            </div>

        </div>
    </div>
</div>
