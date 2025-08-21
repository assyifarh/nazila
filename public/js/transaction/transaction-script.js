function transactionData() {
    return {
        transactions: [],
        search: '',
        filterType: 'all',
        loading: false,
        error: null,
        transactionToDelete: null,
        pagination: { currentPage: 1, lastPage: 1, total: 0 },

        totalIncome: 0,
        incomeToday: 0,

        createForm: { transaction_date: '', user_id: null, type: '', amount: 0, description: '', reference_id: null, reference_type: '' },
        editForm: { transaction_id: null, transaction_date: '', user_id: null, type: '', amount: 0, description: '', reference_id: null, reference_type: '' },

        // Filter client-side
        get filteredTransactions() {
            return this.transactions.filter(tx => {
                let matchType = this.filterType === 'all' || tx.type === this.filterType;
                let matchSearch = !this.search || (
                    String(tx.transaction_id).includes(this.search) ||
                    (tx.description && tx.description.toLowerCase().includes(this.search.toLowerCase()))
                );
                return matchType && matchSearch;
            });
        },

        searchTransactions() {},
        resetSearch() {
            this.search = '';
            this.filterType = 'all';
        },

        formatDate(dateStr) {
            if (!dateStr) return '-';
            const date = new Date(dateStr);
            return date.toLocaleDateString('id-ID', {
                year: 'numeric',
                month: 'short',
                day: '2-digit'
            });
        },

        // Format Rupiah
        formatRupiah(value) {
            if (value == null) return "-";
            return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 2 }).format(Number(value));
        },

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

        // Ambil totalIncome & incomeToday global
        async fetchStats() {
            const query = `
                query {
                    transactionStats {
                        totalIncome
                        incomeToday
                    }
                }
            `;
            const json = await this.gqlRequest(query);
            if (!json.errors?.length) {
                this.totalIncome = json.data.transactionStats.totalIncome;
                this.incomeToday = json.data.transactionStats.incomeToday;
            }
        },

        async fetchTransactions(page = 1) {
            this.loading = true;
            this.error = null;
            const query = `
                query ($page: Int) {
                    transactions(page: $page) {
                        data {
                            transaction_id
                            transaction_date
                            user_id
                            type
                            amount
                            description
                            reference_id
                            reference_type
                            created_at
                            updated_at
                        }
                        paginatorInfo {
                            total
                            currentPage
                            lastPage
                        }
                    }
                }
            `;
             try {
        const json = await this.gqlRequest(query, { page });
        if (json.errors?.length) {
            this.error = json.errors.map(e => e.message).join(', ');
            this.transactions = [];
            this.pagination = { currentPage: 1, lastPage: 1, total: 0 };
        } else {
            this.transactions = json.data.transactions.data || [];
            this.pagination = json.data.transactions.paginatorInfo || { currentPage: 1, lastPage: 1, total: 0 };
            // **hapus updateStats() di sini** agar total global tetap dari fetchStats()
        }
    } catch (err) {
        this.error = err.message || "Unknown error";
        this.transactions = [];
    } finally {
        this.loading = false;
    }

        },

        async submitCreateForm() {
            const input = {
                ...this.createForm,
                user_id: this.createForm.user_id ? Number(this.createForm.user_id) : null,
                amount: parseFloat(this.createForm.amount) || 0
            };
            const mutation = `
                mutation ($input: CreateTransactionInput!) {
                    createTransaction(input: $input) {
                        transaction_id
                        transaction_date
                        user_id
                        type
                        amount
                        description
                        reference_id
                        reference_type
                        created_at
                        updated_at
                    }
                }
            `;
            try {
                const json = await this.gqlRequest(mutation, { input });
                if (json.errors?.length) {
                    this.error = json.errors.map(e => e.message).join(', ');
                } else {
                    const newTx = json.data.createTransaction;
                    this.transactions = [newTx, ...this.transactions];
                    this.createForm = { transaction_date: '', user_id: null, type: '', amount: 0, description: '', reference_id: null, reference_type: '' };
                    this.updateStats();
                    await this.fetchStats(); // update total global
                    bootstrap.Modal.getInstance(document.getElementById('createTransactionModal'))?.hide();
                }
            } catch (err) {
                this.error = err.message;
            }
        },

        async submitEditForm() {
            const input = {
                ...this.editForm,
                user_id: this.editForm.user_id ? Number(this.editForm.user_id) : null,
                amount: parseFloat(this.editForm.amount) || 0
            };
            const mutation = `
                mutation ($transaction_id: ID!, $input: UpdateTransactionInput!) {
                    updateTransaction(transaction_id: $transaction_id, input: $input) {
                        transaction_id
                        transaction_date
                        user_id
                        type
                        amount
                        description
                        reference_id
                        reference_type
                        created_at
                        updated_at
                    }
                }
            `;
            try {
                const json = await this.gqlRequest(mutation, { transaction_id: this.editForm.transaction_id, input });
                if (json.errors?.length) {
                    this.error = json.errors.map(e => e.message).join(', ');
                } else {
                    const updated = json.data.updateTransaction;
                    this.transactions = this.transactions.map(tx => tx.transaction_id === updated.transaction_id ? updated : tx);
                    this.updateStats();
                    await this.fetchStats(); // update total global
                    bootstrap.Modal.getInstance(document.getElementById(`editTransactionModal-${this.editForm.transaction_id}`))?.hide();
                }
            } catch (err) {
                this.error = err.message;
            }
        },

        confirmDelete(id) {
            this.transactionToDelete = id;
            new bootstrap.Modal(document.getElementById('deleteModal')).show();
        },

        async deleteTransaction() {
            const mutation = `
                mutation ($transaction_id: ID!) {
                    deleteTransaction(transaction_id: $transactionToDelete) { transaction_id }
                }
            `;
            try {
                const json = await this.gqlRequest(mutation, { transaction_id: this.transactionToDelete });
                if (!json.errors?.length) {
                    this.transactions = this.transactions.filter(tx => tx.transaction_id !== this.transactionToDelete);
                    this.updateStats();
                    await this.fetchStats(); // update total global
                }
            } catch (err) {
                this.error = err.message;
            } finally {
                this.transactionToDelete = null;
                bootstrap.Modal.getInstance(document.getElementById('deleteModal'))?.hide();
            }
        },

        prevPage() {
            if (this.pagination.currentPage > 1) this.fetchTransactions(this.pagination.currentPage - 1);
        },

        nextPage() {
            if (this.pagination.currentPage < this.pagination.lastPage) this.fetchTransactions(this.pagination.currentPage + 1);
        },

        openEditModal(trx) {
    // Isi form edit dengan data transaksi
    this.editForm = { ...trx, user_id: trx.user_id ?? null };

    // Tampilkan modal edit
    const modalEl = document.getElementById(`editTransactionModal-${trx.transaction_id}`);
    if (modalEl) {
        const modal = new bootstrap.Modal(modalEl);
        modal.show();
    } else {
        console.error('Edit modal element not found for transaction_id:', trx.transaction_id);
    }
},


        updateStats() {
            const today = new Date().toISOString().slice(0,10);
            this.totalIncome = this.transactions.filter(t => t.type === 'income').reduce((sum, t) => sum + Number(t.amount || 0), 0);
            this.incomeToday = this.transactions.filter(t => t.type === 'income' && t.transaction_date?.slice(0,10) === today).reduce((sum, t) => sum + Number(t.amount || 0), 0);
        },

        init() {
            this.fetchTransactions();
            this.fetchStats(); // ambil total global saat load
        }
    };
}
