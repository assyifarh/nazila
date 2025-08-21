document.addEventListener("DOMContentLoaded", function () {
  const endpoint = "/graphql";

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
      if (data.errors?.length) {
        return { error: data.errors.map((e) => e.message).join(", ") };
      }
      return data.data || {};
    } catch (error) {
      return { error: error.message || "Network error" };
    }
  }

  // --- FORMAT RUPIAH ---
  function formatRupiahDisplay(value) {
    if (value === null || value === undefined || value === "") return "-";
    const number = Number(value);
    if (Number.isNaN(number)) return "-";
    return new Intl.NumberFormat("id-ID", {
      style: "currency",
      currency: "IDR",
      maximumFractionDigits: 0,
    }).format(number);
  }

  // --- FORMAT TANGGAL ---
  function formatDateDisplay(value) {
    if (!value) return "-";
    const date = new Date(value);
    if (isNaN(date)) return value; // fallback kalau format aneh
    return date.toLocaleDateString("id-ID", {
      year: "numeric",
      month: "long",
      day: "numeric",
    });
  }

  window.purchaseData = function () {
    return {
      purchases: [],
      loading: false,
      error: null,
      search: "",
      pagination: { current_page: 1, per_page: 10, last_page: 1, total: 0 },
      purchaseToDelete: null,
      deleteModalInstance: null,
      selectedPurchase: null,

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

      formatRupiah(value) {
        return formatRupiahDisplay(value);
      },

      formatDate(value) {
        return formatDateDisplay(value);
      },

      updatePagination() {
        this.pagination.total = this.purchases.length;
        this.pagination.last_page = Math.max(
          1,
          Math.ceil(this.pagination.total / this.pagination.per_page)
        );
        if (this.pagination.current_page > this.pagination.last_page) {
          this.pagination.current_page = this.pagination.last_page;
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

        const variables = {};
        if (this.search.trim() !== "") variables.search = this.search.trim();

        try {
          const result = await executeQuery(query, variables);

          if (result.error) {
            this.error = result.error;
            this.purchases = [];
          } else {
            this.purchases = result.purchases || [];
          }

          this.updatePagination();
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

      changePage(page) {
        if (page < 1) page = 1;
        if (page > this.pagination.last_page) page = this.pagination.last_page;
        this.pagination.current_page = page;
      },

      confirmDelete(id) {
        this.purchaseToDelete = id;
        const modalEl = document.getElementById("deleteModal");
        this.deleteModalInstance = bootstrap.Modal.getOrCreateInstance(modalEl);
        this.deleteModalInstance.show();
      },

      async deletePurchase() {
        if (!this.purchaseToDelete) return;
        this.loading = true;
        this.error = null;

        const mutation = `
          mutation ($purchase_id: ID!) {
            deletePurchase(purchase_id: $purchase_id) {
              purchase_id
            }
          }
        `;

        try {
          const variables = { purchase_id: this.purchaseToDelete };
          const result = await executeQuery(mutation, variables);

          if (result.error) {
            this.error = result.error;
          } else {
            if (this.deleteModalInstance) this.deleteModalInstance.hide();
            this.purchaseToDelete = null;
            this.fetchPurchases();
          }
        } catch (err) {
          this.error = err.message || "Unknown error";
        } finally {
          this.loading = false;
        }
      },

      viewDetails(purchase) {
        this.selectedPurchase = purchase;
        const modalEl = document.getElementById("detailModal");
        bootstrap.Modal.getOrCreateInstance(modalEl).show();
      },

      openCreateModal() {
        const modalEl = document.getElementById("createPurchaseModal");
        bootstrap.Modal.getOrCreateInstance(modalEl).show();
      },

      openEditModal(purchase) {
        this.selectedPurchase = purchase;
        const modalEl = document.getElementById(
          `editPurchaseModal-${purchase.purchase_id}`
        );
        bootstrap.Modal.getOrCreateInstance(modalEl).show();
      },

      init() {
        this.fetchPurchases();
      },
    };
  };
});
