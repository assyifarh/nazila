<!-- Edit User Modal -->
<div class="modal fade" id="editUserModal-{{ $user->user_id }}" tabindex="-1" aria-labelledby="editUserModalLabel-{{ $user->user_id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <!-- Header Modal -->
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title" id="editUserModalLabel-{{ $user->user_id }}">Edit User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <!-- Body Modal -->
            <div class="modal-body">
                <form method="POST" action="{{ route('users.update', $user->user_id) }}">
                    @csrf
                    @method('PUT')

                    {{-- Username --}}
                    <div class="mb-3">
                        <label for="username-{{ $user->user_id }}" class="form-label">Username</label>
                        <input
                            type="text"
                            id="username-{{ $user->user_id }}"
                            name="username"
                            class="form-control @error('username') is-invalid @enderror"
                            value="{{ old('username', $user->username) }}"
                            required>
                        @error('username')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Fullname --}}
                    <div class="mb-3">
                        <label for="fullname-{{ $user->user_id }}" class="form-label">Fullname</label>
                        <input
                            type="text"
                            id="fullname-{{ $user->user_id }}"
                            name="fullname"
                            class="form-control @error('fullname') is-invalid @enderror"
                            value="{{ old('fullname', $user->fullname) }}"
                            required>
                        @error('fullname')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div class="mb-3">
                        <label for="email-{{ $user->user_id }}" class="form-label">Email</label>
                        <input
                            type="email"
                            id="email-{{ $user->user_id }}"
                            name="email"
                            class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email', $user->email) }}">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Password --}}
                    <div class="mb-3">
                        <label for="password-{{ $user->user_id }}" class="form-label">Password</label>
                        <input
                            type="password"
                            id="password-{{ $user->user_id }}"
                            name="password"
                            class="form-control @error('password') is-invalid @enderror"
                            placeholder="Leave blank to keep current password">
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Role --}}
                    <div class="mb-3">
                        <label for="role-{{ $user->user_id }}" class="form-label">Role</label>
                        <select
                            id="role-{{ $user->user_id }}"
                            name="role"
                            class="form-select @error('role') is-invalid @enderror"
                            required>
                            <option value="owner" {{ old('role', $user->role) == 'owner' ? 'selected' : '' }}>Owner</option>
                            <option value="customer" {{ old('role', $user->role) == 'customer' ? 'selected' : '' }}>Customer</option>
                        </select>
                        @error('role')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Active --}}
                    <div class="mb-3 form-check">
                        <!-- hidden agar kalau tidak dicentang tetap terkirim -->
                        <input type="hidden" name="is_active" value="0">
                        <input
                            type="checkbox"
                            class="form-check-input @error('is_active') is-invalid @enderror"
                            id="is_active-{{ $user->user_id }}"
                            name="is_active"
                            value="1"
                            {{ old('is_active', $user->is_active) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_active-{{ $user->user_id }}">Active</label>
                        @error('is_active')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Footer Modal -->
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-warning">Update User</button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
