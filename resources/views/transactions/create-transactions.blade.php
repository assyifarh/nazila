<!-- Modal Create Transaction -->
<div class="modal fade" id="createTransactionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Add Transaction</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form x-on:submit.prevent="submitCreateForm()">
                    {{-- Date --}}
                    <div class="mb-3">
                        <label for="transaction_date" class="form-label">Transaction Date</label>
                        <input type="date" id="transaction_date" x-model="createForm.transaction_date"
                               class="form-control" required>
                    </div>

                    {{-- User --}}
                    <div class="mb-3">
                        <label for="user_id" class="form-label">User</label>
                        <select id="user_id" x-model="createForm.user_id" class="form-select" required>
                            <option value="">-- Select User --</option>
                            @foreach($users as $user)
                                <option value="{{ $user->user_id }}">{{ $user->username }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Type --}}
                    <div class="mb-3">
                        <label for="type" class="form-label">Type</label>
                        <select id="type" x-model="createForm.type" class="form-select" required>
                            <option value="">-- Select Type --</option>
                            <option value="income">Income</option>
                            <option value="expense">Expense</option>
                        </select>
                    </div>

                    {{-- Amount --}}
                    <div class="mb-3">
                        <label for="amount" class="form-label">Amount</label>
                        <input type="number" id="amount" x-model.number="createForm.amount"
                               class="form-control" min="0" step="0.01" required>
                    </div>

                    {{-- Description --}}
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea id="description" x-model="createForm.description"
                                  class="form-control" rows="2" required></textarea>
                    </div>

                    {{-- Reference Type --}}
                    <div class="mb-3">
                        <label for="reference_type" class="form-label">Reference Type</label>
                        <input type="text" id="reference_type" x-model="createForm.reference_type"
                               class="form-control" placeholder="Optional">
                    </div>

                    {{-- Reference ID --}}
                    <div class="mb-3">
                        <label for="reference_id" class="form-label">Reference ID</label>
                        <input type="text" id="reference_id" x-model="createForm.reference_id"
                               class="form-control" placeholder="Optional">
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Add Transaction</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
