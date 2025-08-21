function saleData() {
    return {
        sales: [],
        customers: [],
        users: [],
        products: [],
        search: '',
        loading: false,
        deleting: false,
        error: null,
        saleToDelete: null,
        detailSale: null,

        editForm: {
            sale_id: null,
            customer_id: null,
            user_id: null,
            date: new Date().toISOString().split('T')[0], // default hari ini
            total: 0,
            payment_status: 'unpaid',
            paid_amount: 0,
            due_date: '',
            sale_type: 'eceran',
            payment_method: 'cash',
            note: ''
        },

        items: [],
        total: 0,

        async gqlRequest(query, variables = {}) {
            try {
                const res = await fetch('/graphql', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify({ query, variables })
                });
                return await res.json();
            } catch (err) {
                return { errors: [{ message: 'Network error: ' + err.message }] };
            }
        },

        // --- Fetch master data ---
        async fetchMasters() {
            const query = `
                query {
                    customers { customer_id name }
                    users { user_id username }
                    products { product_id product_name selling_price wholesale_price }
                }
            `;
            try {
                const result = await this.gqlRequest(query);
                if (!result.errors) {
                    this.customers = result.data.customers || [];
                    this.users = result.data.users || [];
                    this.products = result.data.products || [];
                } else {
                    console.error("GraphQL error:", result.errors);
                }
            } catch (err) {
                console.error("Fetch masters error:", err);
            }
        },

        // --- Fetch sales ---
        async fetchSales() {
            this.loading = true;
            this.error = null;
            const query = `
                query ($search: String) {
                    sales(search: $search) {
                        sale_id
                        customer { customer_id name }
                        user { user_id username }
                        date
                        total
                        payment_status
                        paid_amount
                        due_date
                        sale_type
                        payment_method
                        note
                        saleDetails {
                            detail_id
                            product { product_id product_name selling_price wholesale_price }
                            quantity
                            price
                            subtotal
                        }
                    }
                }
            `;
            const variables = { search: this.search.trim() || null };
            try {
                const json = await this.gqlRequest(query, variables);
                if (json.errors?.length) {
                    this.error = json.errors.map(e => e.message).join(', ');
                    this.sales = [];
                } else {
                    this.sales = json.data?.sales || [];
                }
            } catch (err) {
                this.error = err.message || "Unknown error";
                this.sales = [];
            } finally {
                this.loading = false;
            }
        },

        searchSales() { this.fetchSales(); },
        resetSearch() { this.search = ''; this.fetchSales(); },

        // --- Delete ---
        confirmDelete(saleId) {
            this.saleToDelete = saleId;
            const modalEl = document.getElementById('deleteModal');
            if (modalEl) new bootstrap.Modal(modalEl).show();
        },

        async deleteSale() {
            if (!this.saleToDelete) return;
            this.deleting = true;
            this.error = null;
            const mutation = `
                mutation ($sale_id: ID!) {
                    deleteSale(sale_id: $sale_id) { sale_id }
                }
            `;
            try {
                const variables = { sale_id: this.saleToDelete };
                const json = await this.gqlRequest(mutation, variables);
                if (json.errors?.length) {
                    this.error = json.errors.map(e => e.message).join(', ');
                } else {
                    this.sales = this.sales.filter(s => s.sale_id !== this.saleToDelete);
                    const modalEl = document.getElementById('deleteModal');
                    bootstrap.Modal.getInstance(modalEl)?.hide();
                }
            } catch (err) {
                this.error = err.message || "Unknown error";
            } finally {
                this.deleting = false;
                this.saleToDelete = null;
            }
        },

        // --- Edit ---
        openEditModal(sale) {
            this.editForm = {
                sale_id: sale.sale_id,
                customer_id: sale.customer?.customer_id || null,
                user_id: sale.user?.user_id || null,
                date: sale.date || new Date().toISOString().split('T')[0],
                total: sale.total || 0,
                payment_status: sale.payment_status || 'unpaid',
                paid_amount: sale.paid_amount || 0,
                due_date: sale.due_date || '',
                sale_type: sale.sale_type || 'eceran',
                payment_method: sale.payment_method || 'cash',
                note: sale.note || ''
            };
            this.items = sale.saleDetails?.map(d => ({
                detail_id: d.detail_id,
                product_id: d.product?.product_id || null,
                quantity: d.quantity,
                price: (this.editForm.sale_type === 'grosir') ? d.product.wholesale_price : d.product.selling_price,
                subtotal: d.subtotal
            })) || [];
            if (this.items.length === 0) this.addItem();
            this.updateTotal();

            const modalEl = document.getElementById(`editSaleModal-${sale.sale_id}`);
            if (modalEl) new bootstrap.Modal(modalEl).show();
        },

        async submitEditForm() {
            if (!this.editForm.sale_id) return;
            try {
                const res = await fetch(`/sales/${this.editForm.sale_id}`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ ...this.editForm, items: this.items })
                });
                if (!res.ok) throw new Error('Failed to update sale');
                await this.fetchSales();
                const modalEl = document.getElementById(`editSaleModal-${this.editForm.sale_id}`);
                bootstrap.Modal.getInstance(modalEl)?.hide();
            } catch (err) {
                this.error = err.message;
            }
        },

        // --- Create ---
        addItem() {
            const newItem = { product_id: '', quantity: 1, price: 0, subtotal: 0 };
            this.items.push(newItem);
            this.updateTotal();
        },

        removeItem(index) {
            this.items.splice(index, 1);
            this.updateTotal();
        },

        updateItemPrice(index) {
            const selected = this.products.find(p => p.product_id === this.items[index].product_id);
            if (selected) {
                this.items[index].price = (this.editForm.sale_type === 'grosir') ? selected.wholesale_price : selected.selling_price;
                this.updateSubtotal(index);
            }
        },

        updateSubtotal(index) {
            const item = this.items[index];
            item.subtotal = (item.quantity || 0) * (item.price || 0);
            this.updateTotal();
        },

        updateTotal() {
            this.total = this.items.reduce((sum, i) => sum + (i.subtotal || 0), 0);
            this.editForm.total = this.total;
        },

        async submitCreateForm() {
            try {
                const res = await fetch("/sales", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({ ...this.editForm, items: this.items }),
                });

                if (!res.ok) throw new Error("Failed to create sale");
                const data = await res.json();

                // kalau backend return sale baru
                if (data.sale) {
                    this.sales.unshift(data.sale);
                } else {
                    await this.fetchSales();
                }

                this.resetForm();

                const modalEl = document.getElementById("createSaleModal");
                bootstrap.Modal.getInstance(modalEl)?.hide();

            } catch (err) {
                this.error = err.message;
            }
        },

        resetForm() {
            this.editForm = {
                sale_id: null,
                customer_id: null,
                user_id: null,
                date: new Date().toISOString().split('T')[0],
                total: 0,
                payment_status: 'unpaid',
                paid_amount: 0,
                due_date: '',
                sale_type: 'eceran',
                payment_method: 'cash',
                note: ''
            };
            this.items = [];
            this.addItem();
        },

        watchSaleType() {
            this.items.forEach((item, index) => {
                const selected = this.products.find(p => p.product_id === item.product_id);
                if (selected) {
                    item.price = (this.editForm.sale_type === 'grosir') ? selected.wholesale_price : selected.selling_price;
                    this.updateSubtotal(index);
                }
            });
        },

        formatRupiah(value) {
            if (value == null) return '-';
            return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR' }).format(value);
        },

        formatDate(value) {
            if (!value) return '-';
            return new Date(value).toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });
        },

        formatPaymentStatus(status) {
            if (!status) return '-';
            const map = { paid: 'Paid', partial: 'Partial', unpaid: 'Unpaid' };
            return map[status.toLowerCase()] || status;
        },

        init() {
            this.fetchMasters();
            this.fetchSales();
            this.addItem();
        }
    };
}
