function purchaseDetailData() {
    return {
        purchaseDetails: [],
        purchases: [],
        products: [],
        search: '',
        loading: false,
        deleting: false,
        error: null,
        purchaseDetailToDelete: null,
        editForm: {
            detail_id: null,
            purchase_id: null,
            product_id: null,
            quantity: 0,
            price: 0,
            subtotal: 0,
        },

        async gqlRequest(query, variables = {}) {
            try {
                const res = await fetch('/graphql', {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "Accept": "application/json"
                    },
                    body: JSON.stringify({ query, variables }),
                });
                const json = await res.json();
                if (json.errors) {
                    console.error("GraphQL Errors:", json.errors);
                }
                return json;
            } catch (err) {
                console.error("Network error:", err);
                return { errors: [{ message: "Network error: " + err.message }] };
            }
        },

        async fetchPurchaseDetails() {
            this.loading = true;
            this.error = null;

            const query = `
                query ($search: String) {
                    purchaseDetails(search: $search) {
                        detail_id
                        purchase { purchase_id supplier_name }
                        product { product_id product_name }
                        quantity
                        price
                        subtotal
                    }
                }
            `;

            // kalau search kosong → jangan kirim null, cukup undefined
            const variables = {};
            if (this.search.trim() !== "") {
                variables.search = this.search.trim();
            }

            try {
                const json = await this.gqlRequest(query, variables);
                if (json.errors?.length) {
                    this.error = json.errors.map(e => e.message).join(", ");
                    this.purchaseDetails = [];
                } else {
                    this.purchaseDetails = json.data?.purchaseDetails || [];
                }
            } catch (err) {
                this.error = err.message || "Unknown error";
                this.purchaseDetails = [];
            } finally {
                this.loading = false;
            }
        },

        searchPurchaseDetails() {
            this.fetchPurchaseDetails();
        },

        resetSearch() {
            this.search = '';
            this.fetchPurchaseDetails();
        },

        confirmDelete(id) {
            this.purchaseDetailToDelete = id;
            const modalEl = document.getElementById("deletePurchaseDetailModal");
            if (modalEl) {
                new bootstrap.Modal(modalEl).show();
            } else {
                console.error("Delete modal not found");
            }
        },

        async deletePurchaseDetail() {
            if (!this.purchaseDetailToDelete) return;
            this.deleting = true;
            this.error = null;

            const mutation = `
                mutation ($detail_id: ID!) {
                    deletePurchaseDetail(detail_id: $detail_id) { detail_id }
                }
            `;

            try {
                const variables = { detail_id: this.purchaseDetailToDelete };
                const json = await this.gqlRequest(mutation, variables);
                if (json.errors?.length) {
                    this.error = json.errors.map(e => e.message).join(", ");
                } else {
                    await this.fetchPurchaseDetails();
                }
            } catch (err) {
                this.error = err.message || "Unknown error";
            } finally {
                this.deleting = false;
                this.purchaseDetailToDelete = null;
            }
        },

        openEditModal(detail) {
            this.editForm = {
                detail_id: detail.detail_id,
                purchase_id: detail.purchase?.purchase_id ?? null,
                product_id: detail.product?.product_id ?? null,
                quantity: detail.quantity ?? 0,
                price: detail.price ?? 0,
                subtotal: detail.subtotal ?? 0,
            };
            const modalEl = document.getElementById(`editPurchaseDetailModal-${detail.detail_id}`);
            if (modalEl) {
                new bootstrap.Modal(modalEl).show();
            } else {
                console.error(`Modal editPurchaseDetailModal-${detail.detail_id} not found`);
            }
        },

        async submitEditForm() {
            if (!this.editForm.detail_id) return;

            const mutation = `
                mutation ($detail_id: ID!, $input: PurchaseDetailUpdateInput!) {
                    updatePurchaseDetail(detail_id: $detail_id, input: $input) {
                        detail_id
                        purchase_id
                        product_id
                        quantity
                        price
                        subtotal
                    }
                }
            `;

            try {
                const variables = {
                    detail_id: this.editForm.detail_id,
                    input: {
                        purchase_id: this.editForm.purchase_id,
                        product_id: this.editForm.product_id,
                        quantity: this.editForm.quantity,
                        price: this.editForm.price,
                    }
                };

                const json = await this.gqlRequest(mutation, variables);

                if (json.errors?.length) {
                    this.error = json.errors.map(e => e.message).join(", ");
                } else {
                    await this.fetchPurchaseDetails();
                    const modalEl = document.getElementById(`editPurchaseDetailModal-${this.editForm.detail_id}`);
                    if (modalEl) bootstrap.Modal.getInstance(modalEl)?.hide();
                }
            } catch (err) {
                this.error = err.message;
            }
        },

        init() {
            this.fetchPurchaseDetails();
        },

        formatRupiah(value) {
            if (value == null) return "-";
            return new Intl.NumberFormat("id-ID", {
                style: "currency",
                currency: "IDR",
                minimumFractionDigits: 0
            }).format(value);
        }
    };
}
