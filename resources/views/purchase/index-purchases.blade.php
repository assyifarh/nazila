@extends('layouts.main')

@section('content')
<div x-data="purchaseData()" x-init="init()" class="container py-4">

  <!-- Header -->
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Purchase List</h1>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createPurchaseModal">
      <i class="bi bi-plus-lg me-2"></i> Add New Purchase
    </button>
  </div>

  <!-- Stats -->
  <div class="row g-3 mb-4">
    <div class="col-md-4">
      <div class="card shadow-sm">
        <div class="card-body d-flex justify-content-between align-items-center">
          <div>
            <small class="text-muted">Total (current page)</small>
            <h4 class="mb-0" x-text="purchases.length"></h4>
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
          <label for="search" class="form-label">Search Purchases</label>
          <input type="text" id="search" x-model="search"
                 placeholder="Type to search..." class="form-control"
                 @keydown.enter.prevent="searchPurchases()">
        </div>
        <div class="col-md-4 d-flex justify-content-end">
          <button class="btn btn-primary me-2" @click="searchPurchases()">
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
      Loading purchases...
    </div>
  </div>

  <div class="mb-3" x-show="!loading && error">
    <div class="alert alert-danger d-flex align-items-center" role="alert">
      <i class="bi bi-exclamation-triangle me-2"></i>
      <span x-text="error"></span>
    </div>
  </div>

  <!-- Purchase Table -->
  <div class="card shadow-sm">
    <div class="table-responsive">
      <table class="table table-hover mb-0">
        <thead class="table-light">
          <tr>
            <th>ID</th>
            <th>Purchase Date</th>
            <th>Supplier</th>
            <th style="text-align: right; padding-right: 5rem;">Total Amount</th>
            <th>Note</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <template x-for="purchase in purchases" :key="purchase.purchase_id">
            <tr>
              <td x-text="purchase.purchase_id"></td>
              <td x-text="formatDate(purchase.purchase_date)"></td>
              <td x-text="purchase.supplier_name"></td>
              <td style="text-align: right; padding-right: 5rem;" x-text="formatRupiah(purchase.total_amount)"></td>
              <td x-text="purchase.note ?? '-'"></td>
              <td class="text-nowrap">
                {{-- <button class="btn btn-sm btn-info me-1" @click="viewDetails(purchase)">
                  <i class="bi bi-eye"></i>
                </button> --}}
                <button class="btn btn-sm btn-warning me-1"
                        :data-bs-target="`#editPurchaseModal-${purchase.purchase_id}`"
                        data-bs-toggle="modal">
                  <i class="bi bi-pencil-square"></i>
                </button>
                <button class="btn btn-sm btn-danger" @click="confirmDelete(purchase.purchase_id)">
                  <i class="bi bi-trash"></i>
                </button>
              </td>
            </tr>
          </template>

          <tr x-show="!loading && purchases.length === 0">
            <td colspan="6" class="text-center text-muted">No Purchases Found</td>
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
          Are you sure you want to delete this purchase?
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="button" class="btn btn-danger" @click="deletePurchase()">Delete</button>
        </div>
      </div>
    </div>
  </div>

  {{-- Include Create/Edit/Detail Modals via Blade --}}
  {{-- @include('purchase.detail-purchases') --}}
  @include('purchase.create-purchases')

  @foreach($purchases as $purchase)
    @include('purchase.edit-purchases', ['purchase' => $purchase])
  @endforeach

</div>

@push('scripts')
<script src="{{ asset('js/purchase/purchase-script.js') }}"></script>
@endpush
@endsection
