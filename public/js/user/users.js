document.addEventListener("DOMContentLoaded", function () {
  const endpoint = "/graphql";

  // Fungsi helper eksekusi GraphQL
  async function executeQuery(query, variables = {}) {
    try {
      const response = await fetch(endpoint, {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
          "Accept": "application/json",
        },
        body: JSON.stringify({ query, variables }),
      });

      const data = await response.json();
      console.log("GraphQL Response:", data);

      if (data.errors && data.errors.length) {
        const msg = data.errors.map(e => e.message).join(", ");
        return { error: msg };
      }
      return data.data || {};
    } catch (error) {
      console.error("GraphQL Error:", error);
      return { error: error.message || "Network error" };
    }
  }

  // === Users Alpine Component ===
  window.userData = function () {
    return {
      users: [],
      loading: false,
      error: null,
      pagination: { total: 0, currentPage: 1, lastPage: 1 },
      search: "",
      filterRole: "all",
      userToDelete: null,
      deleteModalInstance: null,

      init() {
        this.fetchUsers();
      },

      async fetchUsers(page = 1) {
        this.loading = true;
        this.error = null;

        const query = `
          query ($search: String, $role: String, $page: Int) {
            users(search: $search, role: $role, page: $page) {
              data {
                user_id
                username
                fullname
                email
                role
                is_active
              }
              paginatorInfo {
                total
                currentPage
                lastPage
              }
            }
          }
        `;

        const variables = {
          search: this.search.trim() || null,
          role: this.filterRole !== "all" ? this.filterRole : null,
          page: page
        };

        const result = await executeQuery(query, variables);

        if (result.error) {
          this.error = result.error;
          this.users = [];
        } else if (result.users) {
          this.users = result.users.data;
          this.pagination = result.users.paginatorInfo;
        } else {
          this.users = [];
          this.pagination = { total: 0, currentPage: 1, lastPage: 1 };
        }

        this.loading = false;
      },

      searchUsers() {
        this.fetchUsers(1);
      },

      resetSearch() {
        this.search = "";
        this.filterRole = "all";
        this.fetchUsers(1);
      },

      prevPage() {
        if (this.pagination.currentPage > 1) {
          this.fetchUsers(this.pagination.currentPage - 1);
        }
      },

      nextPage() {
        if (this.pagination.currentPage < this.pagination.lastPage) {
          this.fetchUsers(this.pagination.currentPage + 1);
        }
      },

      // ===== CREATE USER TANPA REFRESH =====
      async createUser(formData) {
        this.loading = true;
        this.error = null;

        const mutation = `
          mutation ($input: UserInput!) {
            createUser(input: $input) {
              user_id
              username
              fullname
              email
              role
              is_active
            }
          }
        `;

        const variables = { input: formData };
        const result = await executeQuery(mutation, variables);

        if (result.error) {
          this.error = result.error;
        } else {
          const newUser = result.createUser;
          if (newUser) {
            // Tambahkan user baru ke list tanpa refresh
            this.users = [newUser, ...this.users];

            // Tutup modal create jika ada
            const modalEl = document.getElementById("createUserModal");
            if (modalEl) {
              const modal = bootstrap.Modal.getInstance(modalEl);
              if (modal) modal.hide();
            }
          }
        }

        this.loading = false;
      },

      confirmDelete(userId) {
        this.userToDelete = userId;
        const modalEl = document.getElementById("deleteModal");
        this.deleteModalInstance = bootstrap.Modal.getOrCreateInstance(modalEl);
        this.deleteModalInstance.show();
      },

      async deleteUser() {
        if (!this.userToDelete) return;

        this.loading = true;
        this.error = null;

        const mutation = `
          mutation ($user_id: ID!) {
            deleteUser(user_id: $user_id) {
              user_id
            }
          }
        `;

        const variables = { user_id: this.userToDelete };
        const result = await executeQuery(mutation, variables);

        if (result.error) {
          this.error = result.error;
        } else {
          if (this.deleteModalInstance) this.deleteModalInstance.hide();
          this.userToDelete = null;
          // Hapus user langsung dari array tanpa refresh
          this.users = this.users.filter(u => u.user_id !== variables.user_id);
        }

        this.loading = false;
      },

      openEditModal(user) {
        const modalEl = document.getElementById(`editUserModal-${user.user_id}`);
        const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
        modal.show();
      }
    };
  };
});
