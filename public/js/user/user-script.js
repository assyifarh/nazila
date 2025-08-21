function userData() {
    return {
        users: [],
        filteredUsers: [],
        search: '',
        filterRole: 'all',
        loading: false,
        error: null,
        userToDelete: null,
        pagination: { currentPage: 1, lastPage: 1, total: 0 },

        createForm: { username: '', fullname: '', email: '', password: '', role: 'owner', is_active: true },
        editForm: { user_id: null, username: '', fullname: '', email: '', role: '', is_active: true, password: '' },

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

        async fetchUsers() {
            this.loading = true;
            this.error = null;
            const query = `query {
                users {
                    user_id
                    username
                    fullname
                    email
                    role
                    is_active
                }
            }`;
            try {
                const json = await this.gqlRequest(query);
                if (json.errors?.length) {
                    this.error = json.errors.map(e => e.message).join(', ');
                    this.users = [];
                    this.filteredUsers = [];
                } else {
                    this.users = json.data?.users || [];
                    this.applyFilter();
                }
            } catch (err) {
                this.error = err.message || "Unknown error";
                this.users = [];
                this.filteredUsers = [];
            } finally {
                this.loading = false;
            }
        },

        applyFilter() {
            let result = [...this.users];
            if (this.search) {
                const term = this.search.toLowerCase();
                result = result.filter(u =>
                    (u.username || '').toLowerCase().includes(term) ||
                    (u.fullname || '').toLowerCase().includes(term) ||
                    (u.email || '').toLowerCase().includes(term)
                );
            }
            if (this.filterRole !== 'all') {
                const roleTerm = this.filterRole.toLowerCase();
                result = result.filter(u => (u.role || '').toLowerCase() === roleTerm);
            }
            this.filteredUsers = result;
            this.pagination.total = result.length;
        },

        searchUsers() { this.applyFilter(); },
        resetSearch() { this.search = ''; this.filterRole = 'all'; this.applyFilter(); },

        confirmDelete(user_id) {
            this.userToDelete = user_id;
            new bootstrap.Modal(document.getElementById('deleteModal')).show();
        },

        async deleteUser() {
            if (!this.userToDelete) return;
            this.error = null;
            const mutation = `mutation ($user_id: ID!) {
                deleteUser(user_id: $user_id) { user_id }
            }`;
            try {
                const json = await this.gqlRequest(mutation, { user_id: this.userToDelete });
                if (json.errors?.length) {
                    this.error = json.errors.map(e => e.message).join(', ');
                } else {
                    this.users = this.users.filter(u => u.user_id !== this.userToDelete);
                    this.applyFilter();
                }
            } catch (err) {
                this.error = err.message || "Unknown error";
            } finally {
                this.userToDelete = null;
            }
        },

        async submitCreateForm() {
            this.error = null;
            if (!this.createForm.username || !this.createForm.fullname || !this.createForm.password) {
                this.error = "Username, Fullname, dan Password wajib diisi!";
                return;
            }
            const mutation = `mutation ($input: CreateUserInput!) {
                createUser(input: $input) {
                    user_id username fullname email role is_active
                }
            }`;
            const variables = { input: { ...this.createForm, is_active: !!this.createForm.is_active } };

            try {
                const json = await this.gqlRequest(mutation, variables);
                if (json.errors?.length) {
                    this.error = json.errors.map(e => e.message).join(', ');
                } else {
                    const newUser = json.data.createUser;

                    // ⬇️ Tambahkan ke array users supaya langsung muncul
                    this.users = [newUser, ...this.users];
                    this.applyFilter();

                    // Reset form
                    this.createForm = { username:'', fullname:'', email:'', password:'', role:'owner', is_active:true };

                    // Tutup modal
                    const modalEl = document.getElementById('createUserModal');
                    if (modalEl) bootstrap.Modal.getInstance(modalEl)?.hide();
                }
            } catch(err) {
                this.error = err.message;
            }
        },

        openEditModal(user) {
            this.editForm = { ...user, password: '' };
            const modalEl = document.getElementById(`editUserModal-${user.user_id}`);
            if (modalEl) new bootstrap.Modal(modalEl).show();
        },

        async submitEditForm() {
            if (!this.editForm.user_id) return;
            const mutation = `mutation ($user_id: ID!, $input: UpdateUserInput!) {
                updateUser(user_id: $user_id, input: $input) {
                    user_id username fullname email role is_active
                }
            }`;

            const variables = {
                user_id: this.editForm.user_id,
                input: {
                    username: this.editForm.username,
                    fullname: this.editForm.fullname,
                    email: this.editForm.email,
                    role: this.editForm.role,
                    is_active: !!this.editForm.is_active
                }
            };
            if (this.editForm.password) variables.input.password = this.editForm.password;

            try {
                const json = await this.gqlRequest(mutation, variables);
                if (json.errors?.length) {
                    this.error = json.errors.map(e => e.message).join(', ');
                } else {
                    const updated = json.data.updateUser;

                    // ⬇️ Update array supaya UI langsung berubah
                    this.users = this.users.map(u => u.user_id === updated.user_id ? updated : u);
                    this.applyFilter();

                    // Tutup modal
                    const modalEl = document.getElementById(`editUserModal-${this.editForm.user_id}`);
                    if (modalEl) bootstrap.Modal.getInstance(modalEl)?.hide();
                }
            } catch(err) {
                this.error = err.message;
            }
        },

        init() { this.fetchUsers(); }
    };
}
