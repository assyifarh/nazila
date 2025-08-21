function stockLogData() {
    return {
        logs: [],
        products: [],
        search: '',
        filterType: 'all', // all, purchase, sale
        pagination: {},
        loading: false,
        deleting: false,
        error: null,
        logToDelete: null,
        editForm: {
            log_id: null,
            product_id: null,
            change_type: '',
            quantity_change: 0,
            date: '',
            note: ''
        },

        // GraphQL request helper
        async gqlRequest(query, variables = {}) {
            try {
                const res = await fetch('/graphql', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ query, variables })
                });
                return await res.json();
            } catch (err) {
                return { errors: [{ message: 'Network error: ' + err.message }] };
            }
        },

        // Fetch logs with pagination and filter
        async fetchLogs(page = 1) {
            this.loading = true;
            this.error = null;

            const query = `
                query ($page: Int, $search: String) {
                  stockLogs(page: $page, search: $search) {
                    data {
                      log_id
                      change_type
                      quantity_change
                      date
                      note
                      activity_date
                      product {
                        product_id
                        product_name
                      }
                    }
                    paginatorInfo {
                      currentPage
                      lastPage
                      total
                    }
                  }
                }
            `;

            const variables = { page, search: this.search || null,
                                change_type: this.filterType !== 'all' ? this.filterType : null
             };

            try {
                const json = await this.gqlRequest(query, variables);
                if (json.errors?.length) {
                    this.error = json.errors.map(e => e.message).join(', ');
                    this.logs = [];
                    this.pagination = {};
                } else {
                    // Filter sale / purchase di sisi frontend
                    let allLogs = json.data?.stockLogs?.data || [];
                    if (this.filterType !== 'all') {
                        allLogs = allLogs.filter(log => log.change_type === this.filterType);
                    }

                    this.logs = allLogs;
                    this.pagination = json.data?.stockLogs?.paginatorInfo || {};
                }
            } catch (err) {
                this.error = err.message || "Unknown error";
                this.logs = [];
                this.pagination = {};
            } finally {
                this.loading = false;
            }
        },

        // Fetch all products
        async fetchProducts() {
            const query = `
                query {
                  products {
                    data {
                      product_id
                      product_name
                    }
                  }
                }
            `;
            try {
                const json = await this.gqlRequest(query);
                this.products = json.data?.products?.data || [];
            } catch {
                this.products = [];
            }
        },

        // Search logs
        searchLogs() {
            this.fetchLogs(1);
        },

        // Reset search and filter
        resetSearch() {
            this.search = '';
            this.filterType = 'all';
            this.fetchLogs(1);
        },

        // Delete confirmation
        confirmDelete(id) {
            this.logToDelete = id;
            new bootstrap.Modal(document.getElementById('deleteModal')).show();
        },

        // Delete log
        async deleteLog() {
            if (!this.logToDelete) return;
            this.deleting = true;
            this.error = null;

            const mutation = `
                mutation ($log_id: ID!) {
                    deleteStockLog(log_id: $log_id) { log_id }
                }
            `;
            try {
                const variables = { log_id: this.logToDelete };
                const json = await this.gqlRequest(mutation, variables);
                if (json.errors?.length) {
                    this.error = json.errors.map(e => e.message).join(', ');
                } else {
                    await this.fetchLogs(this.pagination.currentPage || 1);
                }
            } catch (err) {
                this.error = err.message || "Unknown error";
            } finally {
                this.deleting = false;
                this.logToDelete = null;
            }
        },

        // Open edit modal
        openEditModal(log) {
            this.editForm = {
                log_id: log.log_id,
                product_id: log.product?.product_id || null,
                change_type: log.change_type,
                quantity_change: log.quantity_change,
                date: log.date,
                note: log.note
            };
            const modalEl = document.getElementById(`editStockLogModal-${log.log_id}`);
            if (modalEl) new bootstrap.Modal(modalEl).show();
        },

        // Submit edit form
        async submitEditForm() {
            if (!this.editForm.log_id) return;

            const mutation = `
                mutation ($log_id: ID!, $input: UpdateStockLogInput!) {
                  updateStockLog(log_id: $log_id, input: $input) {
                    log_id
                    change_type
                    quantity_change
                    date
                    note
                    activity_date
                  }
                }
            `;
            const variables = {
                log_id: this.editForm.log_id,
                input: {
                    product_id: this.editForm.product_id,
                    change_type: this.editForm.change_type,
                    quantity_change: this.editForm.quantity_change,
                    date: this.editForm.date,
                    note: this.editForm.note
                }
            };

            try {
                const json = await this.gqlRequest(mutation, variables);
                if (json.errors?.length) {
                    this.error = json.errors.map(e => e.message).join(', ');
                } else {
                    await this.fetchLogs(this.pagination.currentPage || 1);
                    const modalEl = document.getElementById(`editStockLogModal-${this.editForm.log_id}`);
                    if (modalEl) bootstrap.Modal.getInstance(modalEl)?.hide();
                }
            } catch (err) {
                this.error = err.message;
            }
        },

        // Pagination helpers
        goToPage(page) {
            if (page < 1 || page > this.pagination.lastPage) return;
            this.fetchLogs(page);
        },

        nextPage() {
            if (this.pagination.currentPage < this.pagination.lastPage) {
                this.fetchLogs(this.pagination.currentPage + 1);
            }
        },

        prevPage() {
            if (this.pagination.currentPage > 1) {
                this.fetchLogs(this.pagination.currentPage - 1);
            }
        },

        // Format date
        formatDate(value) {
            if (!value) return '-';
            const d = new Date(value);
            return d.toLocaleDateString('id-ID', {
                year: 'numeric',
                month: 'short',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });
        },

        // Badge color helper
        badgeColor(changeType) {
            if (changeType === 'purchase') return 'bg-success';
            if (changeType === 'sale') return 'bg-danger';
            return 'bg-secondary';
        },

        // Init function
        init() {
            this.fetchLogs();
            this.fetchProducts();
        }
    };
}
