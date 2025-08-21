document.addEventListener("DOMContentLoaded", function () {
    const endpoint = "/graphql";

    async function gqlRequest(query, variables = {}) {
        try {
            const res = await fetch(endpoint, {
                method: "POST",
                headers: { "Content-Type": "application/json", "Accept": "application/json" },
                body: JSON.stringify({ query, variables })
            });
            return await res.json();
        } catch (err) {
            return { errors: [{ message: "Network error: " + err.message }] };
        }
    }

    function formatRupiahDisplay(value) {
        if (value == null) return "-";
        return new Intl.NumberFormat("id-ID", {
            style: "currency",
            currency: "IDR",
            minimumFractionDigits: 0
        }).format(Number(value));
    }

    window.transactionData = function () {
        return {
            transactions: [],
            search: '',
            filterType: 'all',
            loading: false,
            deleting: false,
            error: null,
            transactionToDelete: null,
            pagination: { currentPage: 1, lastPage: 1, total: 0 },

            totalIncome: 0,
            incomeToday: 0,

            createForm: { transaction_date: '', user_id: null, type: '', amount: 0, description: '', reference_id: null, reference_type: '' },
            editForm: { transaction_id: null, transaction_date: '', user_id: '', type: '', amount: 0, description: '', reference_id: null, reference_type: '' },

            get filteredTransactions() {
                return this.transactions.filter(tx => {
                    const matchType = this.filterType === 'all' || tx.type === this.filterType;
                    const matchSearch = !this.search || (
                        String(tx.transaction_id).includes(this.search) ||
                        (tx.description && tx.description.toLowerCase().includes(this.search.toLowerCase()))
                    );
                    return matchType && matchSearch;
                });
            },

            formatRupiah(value) { return formatRupiahDisplay(value); },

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
                    const json = await gqlRequest(query, { page });
                    if (json.errors?.length) {
                        this.error = json.errors.map(e => e.message).join(", ");
                        this.transactions = [];
                    } else {
                        this.transactions = json.data.transactions.data || [];
                        this.pagination = json.data.transactions.paginatorInfo || { currentPage: 1, lastPage: 1, total: 0 };
                        this.updateStats();
                    }
                } catch (err) { this.error = err.message || "Unknown error"; }
                finally { this.loading = false; }
            },

            updateStats() {
                const today = new Date().toISOString().slice(0,10);
                this.totalIncome = this.transactions.filter(t => t.type === 'income').reduce((sum, t) => sum + Number(t.amount || 0), 0);
                this.incomeToday = this.transactions.filter(t => t.type === 'income' && t.transaction_date.slice(0,10) === today).reduce((sum, t) => sum + Number(t.amount || 0), 0);
            },

            async submitCreateForm() {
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
                        }
                    }
                `;
                const variables = {
                    input: {
                        ...this.createForm,
                        user_id: Number(this.createForm.user_id),
                        amount: parseFloat(this.createForm.amount)
                    }
                };
                try {
                    const json = await gqlRequest(mutation, variables);
                    if (json.errors?.length) this.error = json.errors.map(e => e.message).join(", ");
                    else {
                        const newTx = json.data.createTransaction;
                        this.transactions = [newTx, ...this.transactions];
                        this.createForm = { transaction_date: '', user_id: null, type: '', amount: 0, description: '', reference_id: null, reference_type: '' };
                        this.updateStats();
                        const modalEl = document.getElementById("createTransactionModal");
                        if (modalEl) bootstrap.Modal.getInstance(modalEl)?.hide();
                    }
                } catch (err) { this.error = err.message; }
            },

            async submitEditForm() {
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
                        }
                    }
                `;
                const variables = { transaction_id: this.editForm.transaction_id, input: { ...this.editForm, user_id: Number(this.editForm.user_id), amount: parseFloat(this.editForm.amount) } };
                try {
                    const json = await gqlRequest(mutation, variables);
                    if (json.errors?.length) this.error = json.errors.map(e => e.message).join(", ");
                    else {
                        const updated = json.data.updateTransaction;
                        this.transactions = this.transactions.map(tx => tx.transaction_id === updated.transaction_id ? updated : tx);
                        this.updateStats();
                        const modalEl = document.getElementById(`editTransactionModal-${this.editForm.transaction_id}`);
                        if (modalEl) bootstrap.Modal.getInstance(modalEl)?.hide();
                    }
                } catch (err) { this.error = err.message; }
            },

            confirmDelete(id) {
                this.transactionToDelete = id;
                new bootstrap.Modal(document.getElementById("deleteModal")).show();
            },

            async deleteTransaction() {
                if (!this.transactionToDelete) return;
                const mutation = `
                    mutation ($transaction_id: ID!) {
                        deleteTransaction(transaction_id: $transactionToDelete) { transaction_id }
                    }
                `;
                try {
                    const json = await gqlRequest(mutation, { transaction_id: this.transactionToDelete });
                    if (!json.errors?.length) this.transactions = this.transactions.filter(tx => tx.transaction_id !== this.transactionToDelete);
                    this.updateStats();
                } catch (err) { this.error = err.message; }
                finally {
                    this.transactionToDelete = null;
                    const modalEl = document.getElementById("deleteModal");
                    if (modalEl) bootstrap.Modal.getInstance(modalEl)?.hide();
                }
            },

            openEditModal(transaction) {
                this.editForm = { ...transaction };
                const modalEl = document.getElementById(`editTransactionModal-${transaction.transaction_id}`);
                if (modalEl) new bootstrap.Modal(modalEl).show();
            },

            prevPage() { if (this.pagination.currentPage > 1) this.fetchTransactions(this.pagination.currentPage - 1); },
            nextPage() { if (this.pagination.currentPage < this.pagination.lastPage) this.fetchTransactions(this.pagination.currentPage + 1); },

            init() { this.fetchTransactions(); }
        };
    };
});
