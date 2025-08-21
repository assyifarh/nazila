@extends('layouts.main')

@section('content')
<div x-data="userData()" x-init="init()" class="container py-4">

  <!-- Header -->
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Users</h1>
    <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createUserModal">
      <i class="bi bi-plus-lg me-2"></i> Add New User
    </a>
  </div>

  <!-- Stats -->
  <div class="row g-3 mb-4">
    <div class="col-md-4">
      <div class="card shadow-sm">
        <div class="card-body d-flex justify-content-between align-items-center">
          <div>
            <small class="text-muted">Total Users</small>
            <h4 class="mb-0" x-text="pagination.total || 0"></h4>
          </div>
          <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-circle">
            <i class="bi bi-people fs-4"></i>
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
          <label for="search" class="form-label">Search Users</label>
          <input type="text" id="search" x-model="search" @input="searchUsers()"
                 placeholder="Search by username, fullname, or email..." class="form-control"
                 @keydown.enter.prevent="searchUsers()">
        </div>
        <div class="col-md-3">
          <label for="filterRole" class="form-label">Filter Role</label>
          <select id="filterRole" x-model="filterRole" class="form-select" @change="searchUsers()">
            <option value="all">All</option>
            <option value="owner">Owner</option>
            <option value="customer">Customer</option>
          </select>
        </div>
        <div class="col-md-4 d-flex justify-content-center">
          <button class="btn btn-primary me-2" @click="searchUsers()">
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
      Loading users...
    </div>
  </div>

  <div class="mb-3" x-show="!loading && error">
    <div class="alert alert-danger d-flex align-items-center">
      <i class="bi bi-exclamation-triangle me-2"></i>
      <span x-text="error"></span>
    </div>
  </div>

  <!-- Users Table -->
  <div class="card shadow-sm">
    <div class="table-responsive">
      <table class="table table-hover mb-0">
        <thead class="table-light">
          <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Fullname</th>
            <th>Email</th>
            <th>Role</th>
            <th>Active</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <template x-for="user in filteredUsers" :key="user.user_id">
            <tr>
              <td x-text="user.user_id"></td>
              <td x-text="user.username"></td>
              <td x-text="user.fullname"></td>
              <td x-text="user.email ?? '-'"></td>
              <td>
                <span class="badge"
                      :class="{
                        'bg-success': user.role === 'owner',
                        'bg-primary': user.role === 'customer',
                        'bg-secondary': user.role !== 'owner' && user.role !== 'customer'
                      }"
                      x-text="user.role">
                </span>
              </td>
              <td x-text="user.is_active ? 'Yes' : 'No'"></td>
              <td class="text-nowrap">
                <button class="btn btn-sm btn-warning" title="Edit User" @click="openEditModal(user)">
                  <i class="bi bi-pencil-square"></i>
                </button>
                <button class="btn btn-sm btn-danger ms-1" title="Delete User" @click="confirmDelete(user.user_id)">
                  <i class="bi bi-trash"></i>
                </button>
              </td>
            </tr>
          </template>

          <tr x-show="!loading && filteredUsers.length === 0">
            <td colspan="7" class="text-center text-muted">No Users Found</td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Pagination Dummy -->
    <div class="d-flex justify-content-between align-items-center p-3">
      <button class="btn btn-secondary" disabled>Previous</button>
      <span>Page 1 of 1</span>
      <button class="btn btn-secondary" disabled>Next</button>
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
          Are you sure you want to delete this user?
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="button" class="btn btn-danger" @click="deleteUser()">Delete</button>
        </div>
      </div>
    </div>
  </div>

  {{-- Include modals --}}
  @include('users.create-users')
  @foreach($users as $user)
      @include('users.edit-users', ['user' => $user])
  @endforeach

</div>

@push('scripts')
<script src="{{ asset('js/user/user-script.js') }}"></script>
@endpush
@endsection
