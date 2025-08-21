function categoryData() {
    return {
        // DATA
        categories: [],
        search: '',
        loading: false,
        deleting: false,
        error: null,
        categoryToDelete: null,
        categoryToEdit: null,

        pagination: {
            current_page: 1,
            per_page: 10,
            last_page: 1,
            total: 0,
            from: 0,
            to: 0,
        },

        // ----------------------
        // REQUEST KE GRAPHQL
        // ----------------------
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
                const json = await res.json();
                console.log('GraphQL response:', json); // debug
                return json;
            } catch (err) {
                console.error('Network error:', err);
                return { errors: [{ message: 'Network error: ' + err.message }] };
            }
        },

        // ----------------------
        // FETCH & SEARCH
        // ----------------------
        async fetchCategories() {
            this.loading = true;
            this.error = null;

            const query = `
                query ($search: String) {
                    categories(search: $search) {
                        category_id
                        category_name
                        created_at
                        updated_at
                    }
                }
            `;
            const variables = this.search.trim() ? { search: this.search.trim() } : { search: null };
            const json = await this.gqlRequest(query, variables);

            if (json.errors?.length) {
                this.error = json.errors.map(e => e.message).join(', ');
                this.categories = [];
            } else {
                this.categories = json.data?.categories || [];
            }

            this.applySearch();
            this.loading = false;
        },

        applySearch() {
            const keyword = this.search.trim().toLowerCase();
            this.filteredCategories = keyword
                ? this.categories.filter(c => (c.category_name || '').toLowerCase().includes(keyword))
                : [...this.categories];

            this.updatePagination();
        },

        searchCategories() {
            this.pagination.current_page = 1;
            this.applySearch();
        },

        resetSearch() {
            this.search = '';
            this.fetchCategories();
        },

        // ----------------------
        // PAGINATION
        // ----------------------
        updatePagination() {
            const { current_page, per_page } = this.pagination;
            this.pagination.total = this.filteredCategories.length;
            this.pagination.last_page = Math.max(1, Math.ceil(this.pagination.total / per_page));
            this.pagination.current_page = Math.min(Math.max(1, current_page), this.pagination.last_page);

            const startIndex = (this.pagination.current_page - 1) * per_page;
            const endIndex = startIndex + per_page;

            this.visibleCategories = this.filteredCategories.slice(startIndex, endIndex);
            this.pagination.from = this.pagination.total ? startIndex + 1 : 0;
            this.pagination.to = Math.min(endIndex, this.pagination.total);

            this.initTooltips();
        },

        changePage(page) {
            this.pagination.current_page = Math.min(Math.max(1, page), this.pagination.last_page);
            this.updatePagination();
        },

        // ----------------------
        // DELETE CATEGORY
        // ----------------------
        confirmDelete(id) {
            this.categoryToDelete = id;
            const modalEl = document.getElementById('deleteModal');
            new bootstrap.Modal(modalEl).show();
        },

        async deleteCategory() {
            if (!this.categoryToDelete) return;

            this.deleting = true;
            this.error = null;

            const mutation = `
                mutation ($category_id: ID!) {
                    deleteCategory(category_id: $category_id) {
                        category_id
                    }
                }
            `;

            try {
                const variables = { category_id: this.categoryToDelete };
                const json = await this.gqlRequest(mutation, variables);

                if (json.errors?.length) {
                    this.error = json.errors.map(e => e.message).join(', ');
                } else {
                    await this.fetchCategories();
                    this.categoryToDelete = null;
                    const modalEl = document.getElementById('deleteModal');
                    bootstrap.Modal.getInstance(modalEl)?.hide();
                }
            } catch (err) {
                this.error = err.message || "Unknown error";
            } finally {
                this.deleting = false;
            }
        },

        // ----------------------
        // EDIT CATEGORY
        // ----------------------
        openEditModal(category) {
            this.categoryToEdit = { ...category };
            const modalEl = document.getElementById('editCategoryModal'); // satu modal dinamis
            new bootstrap.Modal(modalEl).show();
        },

        async updateCategory() {
            if (!this.categoryToEdit) return;

            const mutation = `
                mutation ($id: ID!, $name: String!) {
                    updateCategory(id: $id, input: { category_name: $name }) {
                        category_id
                        category_name
                    }
                }
            `;

            try {
                const variables = {
                    id: this.categoryToEdit.category_id,
                    name: this.categoryToEdit.category_name
                };
                const json = await this.gqlRequest(mutation, variables);

                if (json.errors?.length) {
                    this.error = json.errors.map(e => e.message).join(', ');
                } else {
                    await this.fetchCategories();
                    const modalEl = document.getElementById('editCategoryModal');
                    bootstrap.Modal.getInstance(modalEl)?.hide();
                    this.categoryToEdit = null;
                }
            } catch (err) {
                this.error = err.message || "Unknown error";
            }
        },

        // ----------------------
        // TOOLTIP
        // ----------------------
        initTooltips() {
            setTimeout(() => {
                document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => {
                    new bootstrap.Tooltip(el);
                });
            }, 50);
        },

        // ----------------------
        // INIT
        // ----------------------
        init() {
            this.fetchCategories();
        }
    };
}
