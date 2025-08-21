@extends('layouts.main')

@section('content')
<div x-data="transactionData()" x-init="init()" class="container py-4">

  <!-- Header -->
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Transactions</h1>
    <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createTransactionModal">
      <i class="bi bi-plus-lg me-2"></i> Add New Transaction
    </a>
  </div>

  <!-- Stats: Total, Income, Today Income -->
  <div class="row g-3 mb-4">
    <div class="col-md-4">
      <div class="card shadow-sm">
        <div class="card-body d-flex justify-content-between align-items-center">
          <div>
            <small class="text-muted">Total Transactions</small>
            <h4 class="mb-0" x-text="pagination.total || 0"></h4>
          </div>
          <div class="bg-success bg-opacity-10 text-success p-3 rounded-circle">
            <i class="bi bi-list-ul fs-4"></i>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card shadow-sm">
        <div class="card-body d-flex justify-content-between align-items-center">
          <div>
            <small class="text-muted">Total Income</small>
            <h4 class="mb-0" x-text="formatRupiah(totalIncome) || 0"></h4>
          </div>
          <div class="bg-info bg-opacity-10 text-info p-3 rounded-circle">
            <i class="bi bi-currency-dollar fs-4"></i>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card shadow-sm">
        <div class="card-body d-flex justify-content-between align-items-center">
          <div>
            <small class="text-muted">Income Today</small>
            <h4 class="mb-0" x-text="formatRupiah(incomeToday) || 0"></h4>
          </div>
          <div class="bg-warning bg-opacity-10 text-warning p-3 rounded-circle">
            <i class="bi bi-calendar-event fs-4"></i>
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
          <label for="search" class="form-label">Search Transactions</label>
          <input type="text" id="search" x-model="search"
                 placeholder="Search by ID or description..." class="form-control"
                 @input="searchTransactions()"
                 @keydown.enter.prevent="searchTransactions()">
        </div>
        <div class="col-md-3">
          <label for="filterType" class="form-label">Filter Type</label>
          <select id="filterType" x-model="filterType" class="form-select" @change="searchTransactions()">
            <option value="all">All</option>
            <option value="income">Income</option>
            <option value="expense">Expense</option>
          </select>
        </div>
        <div class="col-md-4 d-flex justify-content-center">
          <button class="btn btn-primary me-2" @click="searchTransactions()">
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
      Loading transactions...
    </div>
  </div>

  <div class="mb-3" x-show="!loading && error">
    <div class="alert alert-danger d-flex align-items-center">
      <i class="bi bi-exclamation-triangle me-2"></i>
      <span x-text="error"></span>
    </div>
  </div>

  <!-- Transactions Table -->
  <div class="card shadow-sm">
    <div class="table-responsive">
      <table class="table table-hover mb-0">
        <thead class="table-light">
          <tr>
            <th>ID</th>
            <th>Date</th>
            <th>Type</th>
            <th>User ID</th>
            <th>Description</th>
            <th class="text-end">Amount</th>
            <th>Reference</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <template x-for="trx in filteredTransactions" :key="trx.transaction_id">
            <tr>
              <td x-text="trx.transaction_id"></td>
              <td x-text="formatDate(trx.transaction_date)"></td>
              <td>
                <span class="badge"
                      :class="{
                        'bg-success': trx.type === 'income',
                        'bg-danger': trx.type === 'expense'
                      }"
                      x-text="trx.type.charAt(0).toUpperCase() + trx.type.slice(1)">
                </span>
              </td>
              <td x-text="trx.user_id"></td>
              <td x-text="trx.description ?? '-'"></td>
              <td class="text-end" x-text="formatRupiah(trx.amount)"></td>
              <td x-text="trx.reference_type ? trx.reference_type + ' #' + trx.reference_id : '-'"></td>
              <td class="text-nowrap">
                <button class="btn btn-sm btn-warning" title="Edit Transaction" @click="openEditModal(trx)">
                  <i class="bi bi-pencil-square"></i>
                </button>
                <button class="btn btn-sm btn-danger ms-1" title="Delete Transaction" @click="confirmDelete(trx.transaction_id)">
                  <i class="bi bi-trash"></i>
                </button>
              </td>
            </tr>
          </template>

          <tr x-show="!loading && filteredTransactions.length === 0">
            <td colspan="8" class="text-center text-muted">No Transactions Found</td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-between align-items-center p-3">
      <button class="btn btn-secondary" :disabled="pagination.currentPage <= 1" @click="prevPage()">Previous</button>
      <span>Page <span x-text="pagination.currentPage"></span> of <span x-text="pagination.lastPage"></span></span>
      <button class="btn btn-secondary" :disabled="pagination.currentPage >= pagination.lastPage" @click="nextPage()">Next</button>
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
          Are you sure you want to delete this transaction?
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="button" class="btn btn-danger" @click="deleteTransaction()">Delete</button>
        </div>
      </div>
    </div>
  </div>
{{-- Include modals --}}
  @include('transactions.create-transactions')
  @foreach($transactions as $trx)
      @include('transactions.edit-transactions', ['transaction' => $trx])
  @endforeach

</div>

@push('scripts')
<script src="{{ asset('js/transaction/transaction-script.js') }}"></script>
@endpush
@endsection
