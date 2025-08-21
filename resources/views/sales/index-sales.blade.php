@extends('layouts.main')

@section('content')
<div x-data="saleData()"
     x-init="
        fetchMasters();
        fetchSales();
        addItem();
     "
     class="container py-4">

  <!-- Header -->
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Sales List</h1>
    <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createSaleModal">
      <i class="bi bi-plus-lg me-2"></i> Add New Sale
    </a>
  </div>

  <!-- Stats -->
  <div class="row g-3 mb-4">
    <div class="col-md-4">
      <div class="card shadow-sm">
        <div class="card-body d-flex justify-content-between align-items-center">
          <div>
            <small class="text-muted">Total (current page)</small>
            <h4 class="mb-0" x-text="sales.length"></h4>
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
          <label for="search" class="form-label">Search Sales</label>
          <input type="text" id="search" x-model.debounce.500ms="search"
                 placeholder="Type to search by customer or note..." class="form-control"
                 @keydown.enter.prevent="searchSales()">
        </div>
        <div class="col-md-4 d-flex justify-content-end">
          <button class="btn btn-primary me-2" @click="searchSales()">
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
      Loading sales...
    </div>
  </div>

  <div class="mb-3" x-show="!loading && error">
    <div class="alert alert-danger d-flex align-items-center" role="alert">
      <i class="bi bi-exclamation-triangle me-2"></i>
      <span x-text="error"></span>
    </div>
  </div>

  <!-- Sales Table -->
  <div class="card shadow-sm">
    <div class="table-responsive">
      <table class="table table-hover mb-0">
        <thead class="table-light">
          <tr>
            <th>Customer</th>
            <th>User</th>
            <th>Date</th>
            <th>Payment Status</th>
            <th class="text-end">Total</th>
            <th class="text-end">Paid Amount</th>
            <th>Due Date</th>
            <th>Sale Type</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <template x-for="sale in sales" :key="sale.sale_id">
            <tr>
              <td x-text="sale.customer ? sale.customer.name : '-'"></td>
              <td x-text="sale.user ? sale.user.username : '-'"></td>
              <td x-text="formatDate(sale.date)"></td>
              <td x-text="formatPaymentStatus(sale.payment_status)"></td>
              <td class="text-end" x-text="formatRupiah(sale.total)"></td>
              <td class="text-end" x-text="formatRupiah(sale.paid_amount)"></td>
              <td x-text="formatDate(sale.due_date)"></td>
              <td x-text="sale.sale_type ?? '-'"></td>
              <td class="text-nowrap">
                <a x-bind:href="'/sales/' + sale.sale_id" class="btn btn-sm btn-info me-1" title="View">
                  <i class="bi bi-eye"></i>
                </a>

                <button class="btn btn-sm btn-warning" title="Edit Sale"
                        :data-bs-target="'#editSaleModal-' + sale.sale_id" data-bs-toggle="modal">
                  <i class="bi bi-pencil-square"></i>
                </button>

                <button class="btn btn-sm btn-danger ms-1" title="Delete Sale" @click="confirmDelete(sale.sale_id)">
                  <i class="bi bi-trash"></i>
                </button>
              </td>
            </tr>
          </template>

          <tr x-show="!loading && sales.length === 0">
            <td colspan="9" class="text-center text-muted">No Sales Found</td>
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
          Are you sure you want to delete this sale?
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="button" class="btn btn-danger" @click="deleteSale()">Delete</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Edit & Create Modals -->
  @foreach($sales as $sale)
    @include('sales.edit-sales', ['sale' => $sale, 'customers' => $customers, 'users' => $users])
  @endforeach

  @include('sales.create-sales', ['customers' => $customers, 'users' => $users])

</div>

@push('scripts')
<script src="{{ asset('js/sale/sale-script.js') }}"></script>
@endpush
@endsection
