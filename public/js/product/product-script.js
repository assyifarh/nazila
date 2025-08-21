function productData() {
    return {
        products: [],
        categories: [],
        search: '',
        loading: false,
        deleting: false,
        error: null,
        productToDelete: null,
        editForm: {
            product_id: null,
            product_code: '',
            product_name: '',
            category_id: null,
            stock: 0,
            purchase_price: 0,
            selling_price: 0,
            wholesale_price: 0,
            wholesale_min_quantity: 0,
        },

        async gqlRequest(query, variables = {}) {
            try {
                const res = await fetch('/graphql', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json', 'Accept': 'application/json'},
                    body: JSON.stringify({ query, variables })
                });
                return await res.json();
            } catch (err) {
                return { errors: [{ message: 'Network error: ' + err.message }] };
            }
        },

        async fetchProducts() {
            this.loading = true;
            this.error = null;

            const query = `
                query ($search: String) {
                    products(search: $search) {
                        product_id
                        product_code
                        product_name
                        category { category_id category_name }
                        stock
                        purchase_price
                        selling_price
                        wholesale_price
                        wholesale_min_quantity
                    }
                }
            `;
            const variables = { search: this.search.trim() === '' ? null : this.search.trim() };

            try {
                const json = await this.gqlRequest(query, variables);
                if (json.errors?.length) {
                    this.error = json.errors.map(e => e.message).join(', ');
                    this.products = [];
                } else {
                    this.products = json.data?.products || [];
                }
            } catch (err) {
                this.error = err.message || "Unknown error";
                this.products = [];
            } finally {
                this.loading = false;
            }
        },

        searchProducts() {
            this.fetchProducts();
        },

        resetSearch() {
            this.search = '';
            this.fetchProducts();
        },

        confirmDelete(id) {
            this.productToDelete = id;
            new bootstrap.Modal(document.getElementById('deleteModal')).show();
        },

        async deleteProduct() {
            if (!this.productToDelete) return;
            this.deleting = true;
            this.error = null;

            const mutation = `
                mutation ($product_id: ID!) {
                    deleteProduct(product_id: $product_id) { product_id }
                }
            `;
            try {
                const variables = { product_id: this.productToDelete };
                const json = await this.gqlRequest(mutation, variables);
                if (json.errors?.length) {
                    this.error = json.errors.map(e => e.message).join(', ');
                } else {
                    await this.fetchProducts();
                }
            } catch (err) {
                this.error = err.message || "Unknown error";
            } finally {
                this.deleting = false;
                this.productToDelete = null;
            }
        },

        openEditModal(product) {
            this.editForm = { ...product };
            const modalEl = document.getElementById(`editProductModal-${product.product_id}`);
            if (modalEl) {
                new bootstrap.Modal(modalEl).show();
            } else {
                console.error(`Modal editProductModal-${product.product_id} not found`);
            }
        },

        async submitEditForm() {
            if (!this.editForm.product_id) return;
            try {
                const res = await fetch(`/products/${this.editForm.product_id}`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify(this.editForm)
                });
                if (!res.ok) throw new Error('Failed to update product');
                await this.fetchProducts();
                const modalEl = document.getElementById(`editProductModal-${this.editForm.product_id}`);
                if (modalEl) bootstrap.Modal.getInstance(modalEl)?.hide();
            } catch (err) {
                this.error = err.message;
            }
        },

        init() {
            this.fetchProducts();
        },

        formatRupiah(value) {
            if (value == null) return '-';
            return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR' }).format(value);
        }
    };
}
