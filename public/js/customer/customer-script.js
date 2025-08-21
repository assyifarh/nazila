function customerData() {
    return {
        customers: [],
        filteredCustomers: [],
        visibleCustomers: [],
        search: '',
        loading: false,
        error: null,
        customerToDelete: null,
        customerToEdit: { customer_id: null, name: '', phone: '', address: '', user_id: null },
        newCustomer: { name: '', phone: '', address: '', user_id: null },

        pagination: { current_page: 1, per_page: 10, last_page: 1, total: 0, from: 0, to: 0 },

        async gqlRequest(query, variables = {}) {
            try {
                const res = await fetch('/graphql', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify({ query, variables }),
                });
                const json = await res.json();
                return json;
            } catch (err) {
                console.error('Network error:', err);
                return { errors: [{ message: 'Network error: ' + err.message }] };
            }
        },

        async fetchCustomers() {
            this.loading = true;
            this.error = null;

            const query = `
                query ($search: String) {
                    customers(search: $search) {
                        customer_id
                        user_id
                        name
                        phone
                        address
                        created_at
                        updated_at
                        user { user_id username }
                    }
                }
            `;
            const variables = { search: this.search.trim() || null };
            const json = await this.gqlRequest(query, variables);

            if (json.errors?.length) {
                this.error = json.errors.map(e => e.message).join(', ');
                this.customers = [];
            } else {
                this.customers = json.data?.customers || [];
            }

            this.applySearch();
            this.loading = false;
        },

        applySearch() {
            const keyword = this.search.trim().toLowerCase();
            this.filteredCustomers = keyword
                ? this.customers.filter(c =>
                      (c.name || '').toLowerCase().includes(keyword) ||
                      (c.phone || '').toLowerCase().includes(keyword) ||
                      (c.address || '').toLowerCase().includes(keyword)
                  )
                : [...this.customers];
            this.updatePagination();
        },

        searchCustomers() {
            this.pagination.current_page = 1;
            this.applySearch();
        },

        resetSearch() {
            this.search = '';
            this.fetchCustomers();
        },

        updatePagination() {
            const { current_page, per_page } = this.pagination;
            this.pagination.total = this.filteredCustomers.length;
            this.pagination.last_page = Math.max(1, Math.ceil(this.pagination.total / per_page));
            this.pagination.current_page = Math.min(Math.max(1, current_page), this.pagination.last_page);

            const start = (this.pagination.current_page - 1) * per_page;
            const end = start + per_page;
            this.visibleCustomers = this.filteredCustomers.slice(start, end);
            this.pagination.from = this.pagination.total ? start + 1 : 0;
            this.pagination.to = Math.min(end, this.pagination.total);
        },

        changePage(page) {
            this.pagination.current_page = Math.min(Math.max(1, page), this.pagination.last_page);
            this.updatePagination();
        },

        openCreateModal() {
            this.newCustomer = { name: '', phone: '', address: '', user_id: null };
            const modalEl = document.getElementById('createCustomerModal');
            if (!modalEl) return;
            bootstrap.Modal.getOrCreateInstance(modalEl).show();
        },

        async createCustomer() {
            if (!this.newCustomer.name.trim()) return;

            try {
                const mutation = `
                    mutation ($input: CustomerCreateInput!) {
                        createCustomer(input: $input) {
                            customer_id
                            name
                            phone
                            address
                            user_id
                        }
                    }
                `;
                // Pastikan user_id dikonversi ke integer
                const variables = {
                    input: {
                        ...this.newCustomer,
                        user_id: this.newCustomer.user_id ? parseInt(this.newCustomer.user_id) : null
                    }
                };
                const json = await this.gqlRequest(mutation, variables);

                if (json.errors?.length) {
                    this.error = json.errors.map(e => e.message).join(', ');
                } else {
                    await this.fetchCustomers();
                    bootstrap.Modal.getInstance(document.getElementById('createCustomerModal'))?.hide();
                    this.newCustomer = { name: '', phone: '', address: '', user_id: null };
                }
            } catch (err) {
                this.error = err.message || 'Unknown error during create';
            }
        },

        openEditModal(customer) {
            this.customerToEdit = { customer_id: null, name: '', phone: '', address: '', user_id: null, ...customer };
            const modalEl = document.getElementById('editCustomerModal');
            if (!modalEl) return;
            bootstrap.Modal.getOrCreateInstance(modalEl).show();
        },

        async updateCustomer() {
            if (!this.customerToEdit?.customer_id) return;

            try {
                const mutation = `
                    mutation ($customer_id: ID!, $input: CustomerUpdateInput!) {
                        updateCustomer(customer_id: $customer_id, input: $input) {
                            customer_id
                            name
                            phone
                            address
                            user_id
                        }
                    }
                `;
                const variables = {
                    customer_id: this.customerToEdit.customer_id,
                    input: {
                        user_id: this.customerToEdit.user_id ? parseInt(this.customerToEdit.user_id) : null,
                        name: this.customerToEdit.name?.trim() || '',
                        phone: this.customerToEdit.phone?.trim() || null,
                        address: this.customerToEdit.address?.trim() || null
                    }
                };
                const json = await this.gqlRequest(mutation, variables);

                if (json.errors?.length) {
                    this.error = json.errors.map(e => e.message).join(', ');
                } else {
                    await this.fetchCustomers();
                    bootstrap.Modal.getInstance(document.getElementById('editCustomerModal'))?.hide();
                    this.customerToEdit = { customer_id: null, name: '', phone: '', address: '', user_id: null };
                }
            } catch (err) {
                this.error = err.message || 'Unknown error during update';
            }
        },

        confirmDelete(customer_id) {
            this.customerToDelete = customer_id;
            const modalEl = document.getElementById('deleteModal');
            if (!modalEl) return;
            bootstrap.Modal.getOrCreateInstance(modalEl).show();
        },

        async deleteCustomer() {
            if (!this.customerToDelete) return;

            try {
                const mutation = `
                    mutation ($customer_id: ID!) {
                        deleteCustomer(customer_id: $customer_id) {
                            customer_id
                        }
                    }
                `;
                const variables = { customer_id: this.customerToDelete };
                const json = await this.gqlRequest(mutation, variables);

                if (json.errors?.length) {
                    this.error = json.errors.map(e => e.message).join(', ');
                } else {
                    await this.fetchCustomers();
                    this.customerToDelete = null;
                    bootstrap.Modal.getInstance(document.getElementById('deleteModal'))?.hide();
                }
            } catch (err) {
                this.error = err.message || 'Unknown error during delete';
            }
        },

        init() {
            this.fetchCustomers();
        }
    };
}
