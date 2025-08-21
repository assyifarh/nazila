<!-- Modal Create Sale -->
<div class="modal fade" id="createSaleModal" tabindex="-1" aria-hidden="true"
     x-data="saleData()"
     x-init="initCreate()">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Add Sale</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form @submit.prevent="submitCreateForm()">

                    <!-- Customer -->
                    <div class="mb-3">
                        <label class="form-label">Customer</label>
                        <select x-model="createForm.customer_id" class="form-select" required>
                            <option value="">-- Select Customer --</option>
                            <template x-if="customers.length > 0">
                                <template x-for="customer in customers" :key="customer.customer_id">
                                    <option :value="customer.customer_id" x-text="customer.name"></option>
                                </template>
                            </template>
                        </select>
                    </div>

                    <!-- User -->
                    <div class="mb-3">
                        <label class="form-label">Sales User</label>
                        <select x-model="createForm.user_id" class="form-select">
                            <option value="">-- Select User --</option>
                            <template x-if="users.length > 0">
                                <template x-for="user in users" :key="user.user_id">
                                    <option :value="user.user_id" x-text="user.username"></option>
                                </template>
                            </template>
                        </select>
                    </div>

                    <!-- Date -->
                    <div class="mb-3">
                        <label class="form-label">Date</label>
                        <input type="date" x-model="createForm.date" class="form-control" required>
                    </div>

                    <!-- Items Table -->
                    <div class="mb-3">
                        <label class="form-label">Items</label>
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Qty</th>
                                    <th>Price</th>
                                    <th>Subtotal</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template x-for="(item, index) in createForm.items" :key="index">
                                    <tr>
                                        <td>
                                            <select x-model="item.product_id" class="form-select"
                                                    @change="updateItemPrice(index, 'create')">
                                                <option value="">-- Select Product --</option>
                                                <template x-if="products.length > 0">
                                                    <template x-for="product in products" :key="product.product_id">
                                                        <option :value="product.product_id" x-text="product.product_name"></option>
                                                    </template>
                                                </template>
                                            </select>
                                        </td>
                                        <td>
                                            <input type="number" x-model.number="item.quantity"
                                                   @input="updateSubtotal(index, 'create')"
                                                   class="form-control" min="1">
                                        </td>
                                        <td>
                                            <input type="number" x-model.number="item.price"
                                                   @input="updateSubtotal(index, 'create')"
                                                   class="form-control" min="0">
                                        </td>
                                        <td x-text="formatRupiah(item.subtotal)"></td>
                                        <td>
                                            <button type="button" class="btn btn-sm btn-danger"
                                                    @click="removeItem(index, 'create')">X</button>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                        <button type="button" class="btn btn-sm btn-primary" @click="addItem('create')">Add Item</button>
                    </div>

                    <!-- Total, Sale Type, Payment Method -->
                    <div class="mb-3 row">
                        <div class="col">
                            <label class="form-label">Total</label>
                            <input type="text" :value="formatRupiah(createForm.total)" class="form-control" readonly>
                        </div>
                        <div class="col">
                            <label class="form-label">Sale Type</label>
                            <select x-model="createForm.sale_type" class="form-select">
                                <option value="eceran">Eceran</option>
                                <option value="grosir">Grosir</option>
                            </select>
                        </div>
                        <div class="col">
                            <label class="form-label">Payment Method</label>
                            <select x-model="createForm.payment_method" class="form-select">
                                <option value="cash">Cash</option>
                                <option value="transfer">Transfer</option>
                            </select>
                        </div>
                    </div>

                    <!-- Payment Status -->
                    <div class="mb-3 row">
                        <div class="col">
                            <label class="form-label">Payment Status</label>
                            <select x-model="createForm.payment_status" class="form-select">
                                <option value="paid">Paid</option>
                                <option value="partial">Partial</option>
                                <option value="unpaid">Unpaid</option>
                            </select>
                        </div>
                        <div class="col">
                            <label class="form-label">Paid Amount</label>
                            <input type="number" x-model.number="createForm.paid_amount" class="form-control">
                        </div>
                        <div class="col">
                            <label class="form-label">Due Date</label>
                            <input type="date" x-model="createForm.due_date" class="form-control">
                        </div>
                    </div>

                    <!-- Note -->
                    <div class="mb-3">
                        <label class="form-label">Note</label>
                        <textarea x-model="createForm.note" class="form-control"></textarea>
                    </div>

                    <!-- Buttons -->
                    <div class="d-flex justify-content-end">
                        <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Add Sale</button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
