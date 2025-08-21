<!-- Create Customer Modal -->
<div class="modal fade" id="createCustomerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <!-- Modal Header -->
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Add Customer</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body">
                <form @submit.prevent="createCustomer">

                    <!-- User Select -->
                    <div class="mb-3">
                        <label for="user_id" class="form-label">User</label>
                            <select
                                id="user_id"
                                x-model.number="newCustomer.user_id"
                                class="form-select"
                                required
                            >
                                <option value="">-- Select User --</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->user_id }}">
                                        {{ $user->username }}
                                    </option>
                                @endforeach
                            </select>

                    </div>

                    <!-- Customer Name -->
                    <div class="mb-3">
                        <label for="customer_name" class="form-label">Name</label>
                        <input
                            type="text"
                            id="customer_name"
                            x-model="newCustomer.name"
                            class="form-control"
                            maxlength="100"
                            placeholder="Enter customer name"
                            required
                        >
                    </div>

                    <!-- Phone -->
                    <div class="mb-3">
                        <label for="customer_phone" class="form-label">Phone</label>
                        <input
                            type="text"
                            id="customer_phone"
                            x-model="newCustomer.phone"
                            class="form-control"
                            maxlength="50"
                            placeholder="Enter phone number"
                        >
                    </div>

                    <!-- Address -->
                    <div class="mb-3">
                        <label for="customer_address" class="form-label">Address</label>
                        <textarea
                            id="customer_address"
                            x-model="newCustomer.address"
                            class="form-control"
                            rows="3"
                            placeholder="Enter address"
                        ></textarea>
                    </div>

                    <!-- Buttons -->
                    <div class="d-flex justify-content-end">
                        <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save Customer</button>
                    </div>

                </form>
            </div>

        </div>
    </div>
</div>
