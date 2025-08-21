<!-- Edit Modal -->
<div class="modal fade" id="editTransactionModal-{{ $transaction->transaction_id }}" tabindex="-1" aria-labelledby="editTransactionModalLabel-{{ $transaction->transaction_id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <!-- Header Modal -->
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title" id="editTransactionModalLabel-{{ $transaction->transaction_id }}">Edit Transaction</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <!-- Body Modal -->
            <div class="modal-body">
                <form method="POST" action="{{ route('transactions.update', $transaction->transaction_id) }}">
                    @csrf
                    @method('PUT')

                    {{-- Transaction Date --}}
                    <div class="mb-3">
                        <label for="transaction_date-{{ $transaction->transaction_id }}" class="form-label">Date</label>
                        <input
                            type="date"
                            id="transaction_date-{{ $transaction->transaction_id }}"
                            name="transaction_date"
                            class="form-control @error('transaction_date') is-invalid @enderror"
                            value="{{ old('transaction_date', $transaction->transaction_date->format('Y-m-d')) }}"
                            required
                        >
                        @error('transaction_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- User --}}
                    <div class="mb-3">
                        <label for="user_id-{{ $transaction->transaction_id }}" class="form-label">User</label>
                        <select
                            id="user_id-{{ $transaction->transaction_id }}"
                            name="user_id"
                            class="form-select @error('user_id') is-invalid @enderror"
                        >
                            <option value="">-- Select User --</option>
                            @foreach($users as $user)
                                <option value="{{ $user->user_id }}"
                                    {{ old('user_id', $transaction->user_id) == $user->user_id ? 'selected' : '' }}>
                                    {{ $user->username }}
                                </option>
                            @endforeach
                        </select>
                        @error('user_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Type --}}
                    <div class="mb-3">
                        <label for="type-{{ $transaction->transaction_id }}" class="form-label">Type</label>
                        <select
                            id="type-{{ $transaction->transaction_id }}"
                            name="type"
                            class="form-select @error('type') is-invalid @enderror"
                            required
                        >
                            <option value="income" {{ old('type', $transaction->type) == 'income' ? 'selected' : '' }}>Income</option>
                            <option value="expense" {{ old('type', $transaction->type) == 'expense' ? 'selected' : '' }}>Expense</option>
                        </select>
                        @error('type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Amount --}}
                    <div class="mb-3">
                        <label for="amount-{{ $transaction->transaction_id }}" class="form-label">Amount</label>
                        <input
                            type="number"
                            step="0.01"
                            id="amount-{{ $transaction->transaction_id }}"
                            name="amount"
                            class="form-control @error('amount') is-invalid @enderror"
                            value="{{ old('amount', $transaction->amount) }}"
                            required
                        >
                        @error('amount')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Description --}}
                    <div class="mb-3">
                        <label for="description-{{ $transaction->transaction_id }}" class="form-label">Description</label>
                        <input
                            type="text"
                            id="description-{{ $transaction->transaction_id }}"
                            name="description"
                            class="form-control @error('description') is-invalid @enderror"
                            value="{{ old('description', $transaction->description) }}"
                            required
                        >
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Reference ID --}}
                    <div class="mb-3">
                        <label for="reference_id-{{ $transaction->transaction_id }}" class="form-label">Reference ID</label>
                        <input
                            type="number"
                            id="reference_id-{{ $transaction->transaction_id }}"
                            name="reference_id"
                            class="form-control @error('reference_id') is-invalid @enderror"
                            value="{{ old('reference_id', $transaction->reference_id) }}"
                        >
                        @error('reference_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Reference Type --}}
                    <div class="mb-3">
                        <label for="reference_type-{{ $transaction->transaction_id }}" class="form-label">Reference Type</label>
                        <input
                            type="text"
                            id="reference_type-{{ $transaction->transaction_id }}"
                            name="reference_type"
                            class="form-control @error('reference_type') is-invalid @enderror"
                            value="{{ old('reference_type', $transaction->reference_type) }}"
                        >
                        @error('reference_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Footer Modal -->
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update Transaction</button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
