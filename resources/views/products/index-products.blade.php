@extends('layouts.main')

@section('content')
<div x-data="productData()" x-init="init()" class="container py-4">

  <!-- Header -->
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Product List</h1>
    <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createProductModal">
      <i class="bi bi-plus-lg me-2"></i> Add New Product
    </a>
  </div>

  <!-- Stats -->
  <div class="row g-3 mb-4">
    <div class="col-md-4">
      <div class="card shadow-sm">
        <div class="card-body d-flex justify-content-between align-items-center">
          <div>
            <small class="text-muted">Total (current page)</small>
            <h4 class="mb-0" x-text="products.length"></h4>
          </div>
          <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-circle">
            <i class="bi bi-box-seam fs-4"></i>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Search -->
  <div class="card mb-4">
        <div class="card-body">
            <div class="row g-3 align-items-end">
                <div class="col-md-8">
                    <label for="search" class="form-label">Search Products</label>
                    <input type="text" id="search" x-model="search"
                           placeholder="Type to search..." class="form-control"
                           @keydown.enter.prevent="searchProducts()">
                </div>
                <div class="col-md-4 d-flex justify-content-end">
                    <button class="btn btn-primary me-2" @click="searchProducts()">
                        <i class="bi bi-search me-1"></i> Search
                    </button>
                    <button class="btn btn-secondary" @click="resetSearch()">
                        <i class="bi bi-x-lg me-1"></i> Reset
                    </button>
                </div>
            </div>
        </div>
    </div>

  <!-- Loading / Error -->
  <div class="mb-3" x-show="loading">
    <div class="alert alert-info d-flex align-items-center" role="alert">
      <i class="bi bi-arrow-repeat me-2"></i>
      Loading products...
    </div>
  </div>

  <div class="mb-3" x-show="!loading && error">
    <div class="alert alert-danger d-flex align-items-center" role="alert">
      <i class="bi bi-exclamation-triangle me-2"></i>
      <span x-text="error"></span>
    </div>
  </div>

  <!-- Product Table -->
  <div class="card shadow-sm">
    <div class="table-responsive">
      <table class="table table-hover mb-0">
        <thead class="table-light">
          <tr>
            <th>ID</th>
            <th>Code</th>
            <th>Name</th>
            <th>Category</th>
            <th class="text-end">Stock</th>
            <th class="text-end">Selling Price</th>
            <th class="text-end">Wholesale Price</th>
            <th class="text-end">Min Qty</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <template x-for="product in products" :key="product.product_id">
            <tr>
              <td x-text="product.product_id"></td>
              <td x-text="product.product_code ?? '-'"></td>
              <td x-text="product.product_name ?? '-'"></td>
              <td x-text="product.category ? product.category.category_name : '-'"></td>
              <td class="text-end" x-text="product.stock ?? 0"></td>
              <td class="text-end" x-text="formatRupiah(product.selling_price)"></td>
              <td class="text-end" x-text="formatRupiah(product.wholesale_price)"></td>
              <td class="text-end" x-text="product.wholesale_min_quantity ?? '-'"></td>
              <td class="text-nowrap">
                <!-- Edit -->
                <button
                  class="btn btn-sm btn-warning"
                  title="Edit Product"
                  :data-bs-target="'#editProductModal-' + product.product_id"
                  data-bs-toggle="modal">
                  <i class="bi bi-pencil-square"></i>
                </button>

                <!-- Delete -->
                <button
                  class="btn btn-sm btn-danger ms-1"
                  title="Delete Product"
                  @click="confirmDelete(product.product_id)">
                  <i class="bi bi-trash"></i>
                </button>
              </td>
            </tr>
          </template>

          <tr x-show="!loading && products.length === 0">
            <td colspan="9" class="text-center text-muted">No Products Found</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Delete Modal -->
  <div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Confirm Delete</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          Are you sure you want to delete this product?
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="button" class="btn btn-danger" @click="deleteProduct()">Delete</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Include Edit Blade for Each Product -->
  @foreach($products as $product)
    @include('products.edit-products', ['product' => $product, 'categories' => $categories])
  @endforeach

  @include('products.create-products', ['categories' => $categories])

</div>

@push('scripts')
<script src="{{ asset('js/product/product-script.js') }}"></script>
@endpush
@endsection
