@extends('layouts.main')

@section('content')
<div x-data="stockLogData()" x-init="init()" class="container py-4">

  <!-- Header -->
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Stock Logs</h1>
    <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createStockLogModal">
      <i class="bi bi-plus-lg me-2"></i> Add New Log
    </a>
  </div>

  <!-- Stats -->
  <div class="row g-3 mb-4">
    <div class="col-md-4">
      <div class="card shadow-sm">
        <div class="card-body d-flex justify-content-between align-items-center">
          <div>
            <small class="text-muted">Total Stock Logs</small>
            <h4 class="mb-0" x-text="pagination.total || 0"></h4>
          </div>
          <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-circle">
            <i class="bi bi-journal-text fs-4"></i>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Search + Filter -->
  <div class="card mb-4">
    <div class="card-body">
      <div class="row g-3 align-items-end">
        <div class="col-md-5">
          <label for="search" class="form-label">Search Logs</label>
          <input type="text" id="search" x-model="search" @input="searchLogs()"
                 placeholder="Search by product or note..." class="form-control"
                 @keydown.enter.prevent="searchLogs()">
        </div>
        <div class="col-md-3">
          <label for="filterType" class="form-label">Filter Type</label>
          <select id="filterType" x-model="filterType" class="form-select" @change="searchLogs()">
            <option value="all">All</option>
            <option value="sale">Sale</option>
            <option value="purchase">Purchase</option>
          </select>
        </div>
        <div class="col-md-4 d-flex justify-content-center">
          <button class="btn btn-primary me-2" @click="searchLogs()">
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
    <div class="alert alert-info d-flex align-items-center">
      <i class="bi bi-arrow-repeat me-2"></i>
      Loading stock logs...
    </div>
  </div>

  <div class="mb-3" x-show="!loading && error">
    <div class="alert alert-danger d-flex align-items-center">
      <i class="bi bi-exclamation-triangle me-2"></i>
      <span x-text="error"></span>
    </div>
  </div>

  <!-- StockLog Table -->
  <div class="card shadow-sm">
    <div class="table-responsive">
      <table class="table table-hover mb-0">
        <thead class="table-light">
          <tr>
            <th>ID</th>
            <th>Product</th>
            <th>Change Type</th>
            <th class="text-end">Quantity</th>
            <th>Date</th>
            <th>Note</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <template x-for="log in logs" :key="log.log_id">
            <tr>
              <td x-text="log.log_id"></td>
              <td x-text="log.product ? log.product.product_name : '-'"></td>
              <td>
                <span class="badge" :class="badgeColor(log.change_type)" x-text="log.change_type"></span>
              </td>
              <td class="text-end" x-text="log.quantity_change ?? 0"></td>
              <td x-text="formatDate(log.date)"></td>
              <td x-text="log.note ?? '-'"></td>
              <td class="text-nowrap">
                <button class="btn btn-sm btn-warning" title="Edit Log" @click="openEditModal(log)">
                  <i class="bi bi-pencil-square"></i>
                </button>
                <button class="btn btn-sm btn-danger ms-1" title="Delete Log" @click="confirmDelete(log.log_id)">
                  <i class="bi bi-trash"></i>
                </button>
              </td>
            </tr>
          </template>

          <tr x-show="!loading && logs.length === 0">
            <td colspan="7" class="text-center text-muted">No Stock Logs Found</td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-between align-items-center p-3">
      <button class="btn btn-secondary" @click="prevPage()" :disabled="(pagination.currentPage || 1) <= 1">Previous</button>
      <span>Page <span x-text="pagination.currentPage || 1"></span> of <span x-text="pagination.lastPage || 1"></span></span>
      <button class="btn btn-secondary" @click="nextPage()" :disabled="(pagination.currentPage || 1) >= (pagination.lastPage || 1)">Next</button>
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
          Are you sure you want to delete this stock log?
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="button" class="btn btn-danger" @click="deleteLog()">Delete</button>
        </div>
      </div>
    </div>
  </div>

  {{-- Include modals --}}
  @include('stocklogs.create-stocklogs')
    @foreach($logs as $log)
        @include('stocklogs.edit-stocklogs', ['log' => $log, 'products' => $products])
    @endforeach

</div>

@push('scripts')
<script src="{{ asset('js/stocklog/stocklog-script.js') }}"></script>
@endpush
@endsection
