document.addEventListener("DOMContentLoaded", function () {
    const endpoint = "/graphql";

    async function executeQuery(query, variables = {}) {
        try {
            const response = await fetch(endpoint, {
                method: "POST",
                headers: { "Content-Type": "application/json", "Accept": "application/json" },
                body: JSON.stringify({ query, variables }),
            });
            const data = await response.json();
            if (data.errors) throw new Error(data.errors.map(e => e.message).join(", "));
            return data.data;
        } catch (error) {
            console.error("GraphQL Error:", error);
            return { error: error.message };
        }
    }

    window.categoryData = function () {
        return {
            categories: [],
            filteredCategories: [],
            visibleCategories: [],
            loading: false,
            error: null,
            search: "",
            newCategoryName: "",
            categoryToEdit: null,
            categoryToDelete: null,
            pagination: { current_page: 1, per_page: 10, last_page: 1, total: 0, from: 0, to: 0 },

            init() { this.fetchCategories(); },

            async fetchCategories() {
                this.loading = true;
                this.error = null;

                const query = `
                    query ($search: String) {
                        categories(search: $search) {
                            category_id
                            category_name
                        }
                    }
                `;
                const variables = { search: this.search.trim() || null };
                const result = await executeQuery(query, variables);

                if (result.error) {
                    this.error = result.error;
                    this.categories = [];
                } else {
                    this.categories = result.categories || [];
                }

                this.applySearch();
                this.loading = false;
            },

            applySearch() {
                const keyword = this.search.trim().toLowerCase();
                this.filteredCategories = keyword
                    ? this.categories.filter(c => (c.category_name || "").toLowerCase().includes(keyword))
                    : [...this.categories];
                this.updatePagination();
            },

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
            },

            changePage(page) {
                this.pagination.current_page = Math.min(Math.max(1, page), this.pagination.last_page);
                this.updatePagination();
            },

            searchCategories() {
                this.pagination.current_page = 1;
                this.applySearch();
            },

            resetSearch() {
                this.search = "";
                this.fetchCategories();
            },

            // ---------------- CREATE ----------------
            openCreateModal() {
                this.newCategoryName = "";
                const modalEl = document.getElementById('createCategoryModal');
                let modalInstance = bootstrap.Modal.getInstance(modalEl);
                if (!modalInstance) modalInstance = new bootstrap.Modal(modalEl);
                modalInstance.show();
            },
            async createCategory() {
                if (!this.newCategoryName.trim()) return;
                const mutation = `
                    mutation ($name: String!) {
                        createCategory(input: { category_name: $name }) {
                            category_id
                            category_name
                        }
                    }
                `;
                const variables = { name: this.newCategoryName.trim() };
                const result = await executeQuery(mutation, variables);
                if (result.error) { this.error = result.error; return; }
                await this.fetchCategories();
                const modalEl = document.getElementById('createCategoryModal');
                bootstrap.Modal.getInstance(modalEl)?.hide();
            },

            // ---------------- EDIT ----------------
            openEditModal(category) {
                this.categoryToEdit = { ...category };
                const modalEl = document.getElementById('editCategoryModal');
                let modalInstance = bootstrap.Modal.getInstance(modalEl);
                if (!modalInstance) modalInstance = new bootstrap.Modal(modalEl);
                modalInstance.show();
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
                const variables = { id: this.categoryToEdit.category_id, name: this.categoryToEdit.category_name };
                const result = await executeQuery(mutation, variables);
                if (result.error) { this.error = result.error; return; }
                await this.fetchCategories();
                const modalEl = document.getElementById('editCategoryModal');
                bootstrap.Modal.getInstance(modalEl)?.hide();
                this.categoryToEdit = null;
            },

            // ---------------- DELETE ----------------
            confirmDelete(category_id) {
                this.categoryToDelete = category_id;
                const modalEl = document.getElementById('deleteModal');
                let modalInstance = bootstrap.Modal.getInstance(modalEl);
                if (!modalInstance) modalInstance = new bootstrap.Modal(modalEl);
                modalInstance.show();
            },
            async deleteCategoryConfirmed() {
                if (!this.categoryToDelete) return;
                const mutation = `
                    mutation ($category_id: ID!) {
                        deleteCategory(category_id: $category_id) {
                            category_id
                        }
                    }
                `;
                const variables = { category_id: this.categoryToDelete };
                const result = await executeQuery(mutation, variables);
                if (result.error) { this.error = result.error; return; }
                this.categories = this.categories.filter(c => c.category_id !== this.categoryToDelete);
                this.applySearch();
                this.categoryToDelete = null;
                const modalEl = document.getElementById('deleteModal');
                bootstrap.Modal.getInstance(modalEl)?.hide();
            },
        };
    };
});
