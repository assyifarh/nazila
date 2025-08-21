document.addEventListener("DOMContentLoaded", function () {
  const endpoint = "/graphql";

  async function executeQuery(query, variables = {}) {
    try {
      const response = await fetch(endpoint, {
        method: "POST",
        headers: { "Content-Type": "application/json", Accept: "application/json" },
        body: JSON.stringify({ query, variables }),
      });
      const data = await response.json();
      if (data.errors && data.errors.length) {
        return { error: data.errors.map(e => e.message).join(", ") };
      }
      return data.data || {};
    } catch (error) {
      return { error: error.message || "Network error" };
    }
  }

  window.customerData = function () {
    return {
      customers: [],
      visibleCustomers: [],
      search: "",
      loading: false,
      error: null,
      pagination: { current_page: 1, per_page: 10, last_page: 1, total: 0, from: 0, to: 0 },

      customerToDelete: null,
      deleteModalInstance: null,

      customerToEdit: { customer_id: null, name: "", phone: "", address: "", user_id: null },
      newCustomer: { name: "", phone: "", address: "", user_id: Number("{{ auth()->id() }}") || null },

      updateVisibleCustomers() {
        const start = (this.pagination.current_page - 1) * this.pagination.per_page;
        const end = start + this.pagination.per_page;
        this.visibleCustomers = this.customers.slice(start, end);
        this.pagination.from = this.customers.length ? start + 1 : 0;
        this.pagination.to = Math.min(end, this.customers.length);
      },

      pagesWindow() {
        const total = this.pagination.last_page || 1;
        const current = this.pagination.current_page || 1;
        const windowSize = 5;
        const half = Math.floor(windowSize / 2);
        let start = Math.max(1, current - half);
        let end = Math.min(total, start + windowSize - 1);
        start = Math.max(1, end - windowSize + 1);
        const pages = [];
        for (let i = start; i <= end; i++) pages.push(i);
        return pages;
      },

      async fetchCustomers(page = 1) {
        this.loading = true;
        this.error = null;

        const query = `
          query ($search: String) {
            customers(search: $search) {
              customer_id
              user_id
              name
              phone
              address
              user { user_id username }
            }
          }
        `;

        const variables = {};
        if (this.search.trim() !== "") variables.search = this.search.trim();

        const result = await executeQuery(query, variables);

        if (result.error) {
          this.error = result.error;
          this.customers = [];
        } else if (result.customers) {
          this.customers = Array.isArray(result.customers) ? result.customers : [];
          this.pagination.total = this.customers.length;
          this.pagination.last_page = Math.max(1, Math.ceil(this.pagination.total / this.pagination.per_page));
          this.pagination.current_page = Math.min(Math.max(1, page), this.pagination.last_page);
          this.updateVisibleCustomers();
        } else {
          this.customers = [];
          this.error = "No customers data found.";
        }

        this.loading = false;
      },

      searchCustomers() {
        this.pagination.current_page = 1;
        this.fetchCustomers(1);
      },

      changePage(page) {
        if (page < 1) page = 1;
        if (page > this.pagination.last_page) page = this.pagination.last_page;
        this.pagination.current_page = page;
        this.updateVisibleCustomers();
      },

      resetNewCustomer() {
        this.newCustomer = { name: "", phone: "", address: "", user_id: Number("{{ auth()->id() }}") || null };
      },

      openCreateModal() {
        this.resetNewCustomer();
        const modalEl = document.getElementById("createCustomerModal");
        if (!modalEl) return;
        bootstrap.Modal.getOrCreateInstance(modalEl).show();
      },

      async createCustomer() {
        if (!this.newCustomer.name.trim()) return;

        const mutation = `
          mutation ($input: CustomerCreateInput!) {
            createCustomer(input: $input) {
              customer_id
              name
              phone
              address
              user_id
            }
          }
        `;

        const input = {
          user_id: this.newCustomer.user_id != null ? Number(this.newCustomer.user_id) : null,
          name: this.newCustomer.name.trim(),
          phone: this.newCustomer.phone?.trim() || null,
          address: this.newCustomer.address?.trim() || null
        };

        const result = await executeQuery(mutation, { input });

        if (result.error) this.error = result.error;
        else {
          bootstrap.Modal.getInstance(document.getElementById("createCustomerModal"))?.hide();
          this.resetNewCustomer();
          this.fetchCustomers(this.pagination.current_page);
        }
      },

      openEditModal(customer) {
        this.customerToEdit = { ...customer };
        const modalEl = document.getElementById(`editCustomerModal-${customer.customer_id}`);
        if (!modalEl) return console.error("Edit modal not found:", customer.customer_id);
        bootstrap.Modal.getOrCreateInstance(modalEl).show();
      },

      async updateCustomer() {
        if (!this.customerToEdit.customer_id) return;

        const mutation = `
          mutation ($customer_id: ID!, $input: CustomerUpdateInput!) {
            updateCustomer(customer_id: $customer_id, input: $input) {
              customer_id
              name
              phone
              address
              user_id
            }
          }
        `;

        const input = {
          user_id: this.customerToEdit.user_id != null ? Number(this.customerToEdit.user_id) : null,
          name: this.customerToEdit.name?.trim() || "",
          phone: this.customerToEdit.phone?.trim() || null,
          address: this.customerToEdit.address?.trim() || null
        };

        const result = await executeQuery(mutation, { customer_id: this.customerToEdit.customer_id, input });

        if (result.error) this.error = result.error;
        else {
          bootstrap.Modal.getInstance(document.getElementById(`editCustomerModal-${this.customerToEdit.customer_id}`))?.hide();
          this.customerToEdit = { customer_id: null, name: "", phone: "", address: "", user_id: null };
          this.fetchCustomers(this.pagination.current_page);
        }
      },

      confirmDelete(customer_id) {
        this.customerToDelete = customer_id;
        const modalEl = document.getElementById("deleteModal");
        if (!modalEl) return;
        this.deleteModalInstance = bootstrap.Modal.getOrCreateInstance(modalEl);
        this.deleteModalInstance.show();
      },

      async deleteCustomer() {
        if (!this.customerToDelete) return;

        const mutation = `
          mutation ($customer_id: ID!) {
            deleteCustomer(customer_id: $customer_id) {
              customer_id
            }
          }
        `;

        const result = await executeQuery(mutation, { customer_id: this.customerToDelete });

        if (result.error) this.error = result.error;
        else {
          this.deleteModalInstance?.hide();
          this.customerToDelete = null;
          this.fetchCustomers(this.pagination.current_page);
        }
      },

      init() {
        this.fetchCustomers(this.pagination.current_page);
      }
    };
  };
});
