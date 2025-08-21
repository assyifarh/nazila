<!-- Edit Customer Modal -->
<div class="modal fade" id="editCustomerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <!-- Header Modal -->
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title">Edit Customer</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <!-- Body Modal -->
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">User ID</label>
                    <input
                        type="text"
                        class="form-control"
                        x-model="customerToEdit.user_id"
                        readonly
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label">Customer Name</label>
                    <input
                        type="text"
                        class="form-control"
                        x-model="customerToEdit.name"
                        maxlength="100"
                        placeholder="Enter customer name"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label">Phone</label>
                    <input
                        type="text"
                        class="form-control"
                        x-model="customerToEdit.phone"
                        maxlength="50"
                        placeholder="Enter phone number"
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label">Address</label>
                    <textarea
                        class="form-control"
                        x-model="customerToEdit.address"
                        placeholder="Enter address"
                        rows="3"
                    ></textarea>
                </div>
            </div>

            <!-- Footer Modal -->
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" @click="updateCustomer()">Update Customer</button>
            </div>

        </div>
    </div>
</div>
