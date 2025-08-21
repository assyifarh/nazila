function purchaseData() {
    return {
        purchases: [],
        search: '',
        loading: false,
        deleting: false,
        error: null,
        purchaseToDelete: null,
        editForm: {
            purchase_id: null,
            purchase_date: '',
            supplier_name: '',
            total_amount: 0,
            note: ''
        },
        newPurchase: {
            purchase_date: '',
            supplier_name: '',
            total_amount: 0,
            note: ''
        },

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

        async fetchPurchases() {
            this.loading = true;
            this.error = null;

            const query = `
                query ($search: String) {
                    purchases(search: $search) {
                        purchase_id
                        purchase_date
                        supplier_name
                        total_amount
                        note
                    }
                }
            `;
            const variables = { search: this.search.trim() || null };

            try {
                const json = await this.gqlRequest(query, variables);
                if (json.errors?.length) {
                    this.error = json.errors.map(e => e.message).join(', ');
                    this.purchases = [];
                } else {
                    this.purchases = json.data?.purchases || [];
                }
            } catch (err) {
                this.error = err.message || "Unknown error";
                this.purchases = [];
            } finally {
                this.loading = false;
            }
        },

        searchPurchases() {
            this.fetchPurchases();
        },

        resetSearch() {
            this.search = '';
            this.fetchPurchases();
        },

        confirmDelete(id) {
            this.purchaseToDelete = id;
            new bootstrap.Modal(document.getElementById('deleteModal')).show();
        },

        async deletePurchase() {
            if (!this.purchaseToDelete) return;
            this.deleting = true;
            this.error = null;

            const mutation = `
                mutation ($purchase_id: ID!) {
                    deletePurchase(purchase_id: $purchase_id) { purchase_id }
                }
            `;
            try {
                const variables = { purchase_id: this.purchaseToDelete };
                const json = await this.gqlRequest(mutation, variables);
                if (json.errors?.length) {
                    this.error = json.errors.map(e => e.message).join(', ');
                } else {
                    await this.fetchPurchases();
                }
            } catch (err) {
                this.error = err.message || "Unknown error";
            } finally {
                this.deleting = false;
                this.purchaseToDelete = null;
            }
        },

        openEditModal(purchase) {
            this.editForm = { ...purchase };
            const modalEl = document.getElementById(`editPurchaseModal-${purchase.purchase_id}`);
            if (modalEl) new bootstrap.Modal(modalEl).show();
            else console.error(`Modal editPurchaseModal-${purchase.purchase_id} not found`);
        },

        async submitEditForm() {
            if (!this.editForm.purchase_id) return;
            try {
                const res = await fetch(`/purchases/${this.editForm.purchase_id}`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        ...this.editForm,
                        total_amount: Number(this.editForm.total_amount) || 0
                    })
                });
                if (!res.ok) throw new Error('Failed to update purchase');
                await this.fetchPurchases();
                const modalEl = document.getElementById(`editPurchaseModal-${this.editForm.purchase_id}`);
                if (modalEl) bootstrap.Modal.getInstance(modalEl)?.hide();
            } catch (err) {
                this.error = err.message;
            }
        },

        openCreateModal() {
            this.newPurchase = { purchase_date: '', supplier_name: '', total_amount: 0, note: '' };
            const modalEl = document.getElementById("createPurchaseModal");
            bootstrap.Modal.getOrCreateInstance(modalEl).show();
        },

        init() {
            this.fetchPurchases();
        },

        formatRupiah(value) {
            if (value == null) return '-';
            return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR' }).format(value);
        },

        formatDate(dateStr) {
            if (!dateStr) return '-';
            const date = new Date(dateStr);
            if (isNaN(date)) return dateStr; // fallback kalau bukan format valid
            return date.toLocaleDateString('id-ID', {
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });
        }
    };
}
