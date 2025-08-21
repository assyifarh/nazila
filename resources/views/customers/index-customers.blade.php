@extends('layouts.main')

@section('content')
<div x-data="customerData()" x-init="init()" class="container py-4">

  <!-- Header -->
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Customer List</h1>
    <button class="btn btn-primary" @click="openCreateModal()">
      <i class="bi bi-plus-lg me-2"></i> Add New Customer
    </button>
  </div>

  <!-- Stats Cards -->
  <div class="row g-3 mb-4">
    <div class="col-md-4">
      <div class="card shadow-sm">
        <div class="card-body d-flex justify-content-between align-items-center">
          <div>
            <small class="text-muted">Total Customers</small>
            <h4 class="mb-0" x-text="customers.length"></h4>
          </div>
          <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-circle">
            <i class="bi bi-people fs-4"></i>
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
          <label for="search" class="form-label">Search Customers</label>
          <input type="text" id="search" x-model="search" class="form-control"
                 placeholder="Type to search..." @keydown.enter.prevent="fetchCustomers()">
        </div>
        <div class="col-md-4 d-flex justify-content-end">
          <button type="button" class="btn btn-primary me-2" @click="fetchCustomers()">
            <i class="bi bi-search me-1"></i> Search
          </button>
          <button type="button" class="btn btn-secondary" @click="search=''; fetchCustomers()">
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
      Loading customers...
    </div>
  </div>

  <div class="mb-3" x-show="!loading && error">
    <div class="alert alert-danger d-flex align-items-center" role="alert">
      <i class="bi bi-exclamation-triangle me-2"></i>
      <span x-text="error"></span>
    </div>
  </div>

  <!-- Customers Table -->
  <div class="card shadow-sm">
    <div class="table-responsive">
      <table class="table table-hover mb-0">
        <thead class="table-light">
          <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Phone</th>
            <th>Address</th>
            <th>User</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <template x-for="customer in visibleCustomers" :key="customer.customer_id">
            <tr>
              <td x-text="customer.customer_id"></td>
              <td x-text="customer.name"></td>
              <td x-text="customer.phone"></td>
              <td x-text="customer.address"></td>
              <td x-text="customer.user?.username || '-'"></td>
              <td class="text-nowrap">
                <button type="button" class="btn btn-sm btn-warning me-1"
                        title="Edit Customer" @click="openEditModal(customer)">
                  <i class="bi bi-pencil-square"></i>
                </button>
                <button type="button" class="btn btn-sm btn-danger"
                        title="Delete Customer" @click="confirmDelete(customer.customer_id)">
                  <i class="bi bi-trash"></i>
                </button>
              </td>
            </tr>
          </template>
          <tr x-show="customers.length === 0">
            <td colspan="6" class="text-center text-muted">No Customers Found</td>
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
          Are you sure you want to delete this customer?
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="button" class="btn btn-danger" @click="deleteCustomer()">Delete</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Include Create/Edit Modals -->
  @include('customers.create-customers')

  @foreach($customers as $customer)
    @include('customers.edit-customers', ['customer' => $customer])
  @endforeach

</div>

@push('scripts')
<script src="{{ asset('js/customer/customer-script.js') }}"></script>
@endpush
@endsection
