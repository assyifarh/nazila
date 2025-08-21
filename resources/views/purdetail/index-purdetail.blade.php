@extends('layouts.main')

@section('content')
<div x-data="purchaseDetailData()" x-init="init()" class="container py-4">

  <!-- Header -->
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Purchase Detail List</h1>
    <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createPurchaseDetailModal">
      <i class="bi bi-plus-lg me-2"></i> Add New Purchase Detail
    </a>
  </div>

  <!-- Stats -->
  <div class="row g-3 mb-4">
    <div class="col-md-4">
      <div class="card shadow-sm">
        <div class="card-body d-flex justify-content-between align-items-center">
          <div>
            <small class="text-muted">Total (current page)</small>
            <h4 class="mb-0" x-text="purchaseDetails.length"></h4>
          </div>
          <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-circle">
            <i class="bi bi-receipt fs-4"></i>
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
          <label for="search" class="form-label">Search Purchase Details</label>
          <input type="text" id="search" x-model="search"
                 placeholder="Type to search..." class="form-control"
                 @keydown.enter.prevent="searchPurchaseDetails()">
        </div>
        <div class="col-md-4 d-flex justify-content-end">
          <button class="btn btn-primary me-2" @click="searchPurchaseDetails()">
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
      Loading purchase details...
    </div>
  </div>

  <div class="mb-3" x-show="!loading && error">
    <div class="alert alert-danger d-flex align-items-center" role="alert">
      <i class="bi bi-exclamation-triangle me-2"></i>
      <span x-text="error"></span>
    </div>
  </div>

  <!-- Purchase Detail Table -->
  <div class="card shadow-sm">
    <div class="table-responsive">
      <table class="table table-hover mb-0">
        <thead class="table-light">
          <tr>
            <th>ID</th>
            <th>Purchase</th>
            <th>Product</th>
            <th class="text-end">Quantity</th>
            <th class="text-end">Price</th>
            <th style="text-align: right; padding-right: 3rem;" class="text-end">Subtotal</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <template x-for="detail in purchaseDetails" :key="detail.detail_id">
            <tr>
              <td x-text="detail.detail_id"></td>
              <td x-text="detail.purchase ? detail.purchase.supplier_name : '-'"></td>
              <td x-text="detail.product ? detail.product.product_name : '-'"></td>
              <td class="text-end" x-text="detail.quantity ?? 0"></td>
              <td class="text-end" x-text="formatRupiah(detail.price)"></td>
              <td style="text-align: right; padding-right: 3rem;" class="text-end" x-text="formatRupiah(detail.subtotal)"></td>
              <td class="text-nowrap">
                <!-- Edit -->
                <button
                  class="btn btn-sm btn-warning"
                  title="Edit Purchase Detail"
                  :data-bs-target="'#editPurchaseDetailModal-' + detail.detail_id"
                  data-bs-toggle="modal">
                  <i class="bi bi-pencil-square"></i>
                </button>

                <!-- Delete -->
                <button
                  class="btn btn-sm btn-danger ms-1"
                  title="Delete Purchase Detail"
                  @click="confirmDelete(detail.detail_id)">
                  <i class="bi bi-trash"></i>
                </button>
              </td>
            </tr>
          </template>

          <tr x-show="!loading && purchaseDetails.length === 0">
            <td colspan="7" class="text-center text-muted">No Purchase Details Found</td>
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
          Are you sure you want to delete this purchase detail?
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="button" class="btn btn-danger" @click="deletePurchaseDetail()">Delete</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal Create & Edit -->
    @foreach($details as $detail)
        @include('purdetail.edit-purdetail', ['detail' => $detail, 'purchases' => $purchases, 'products' => $products])
    @endforeach

        @include('purdetail.create-purdetail', ['purchases' => $purchases, 'products' => $products])

</div>

@push('scripts')
<script src="{{ asset('js/purdetail/purchase-detail-script.js') }}"></script>
@endpush
@endsection
