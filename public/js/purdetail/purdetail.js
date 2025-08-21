document.addEventListener("DOMContentLoaded", function () {
  const endpoint = "/graphql";

  // Fungsi untuk eksekusi query/mutation GraphQL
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

  // Format Rupiah
  function formatRupiahDisplay(value) {
    if (value === null || value === undefined || value === "") return "-";
    const number = Number(value);
    if (Number.isNaN(number)) return "-";

    try {
      return new Intl.NumberFormat("id-ID", {
        style: "currency",
        currency: "IDR",
        maximumFractionDigits: 0,
      }).format(number);
    } catch {
      return "Rp " + String(Math.round(number)).replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }
  }

  // Alpine.js data function
  window.purchaseDetailData = function () {
    return {
      purchaseDetails: [],
      loading: false,
      error: null,
      search: "",
      pagination: {
        current_page: 1,
        last_page: 1,
        per_page: 10,
        total: 0,
      },
      detailToDelete: null,
      deleteModalInstance: null,

      // Hitung window pagination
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

      // Format Rupiah untuk tampilan
      formatRupiah(value) {
        return formatRupiahDisplay(value);
      },

      // Fetch data purchase details dari GraphQL
      async fetchPurchaseDetails(page = 1) {
        this.loading = true;
        this.error = null;

        const query = `
          query ($search: String, $page: Int, $first: Int) {
            purchaseDetails(search: $search, page: $page, first: $first) {
              data {
                detail_id
                purchase_id
                product {
                  product_id
                  product_name
                }
                quantity
                price
                subtotal
                created_at
                updated_at
              }
              paginatorInfo {
                currentPage
                lastPage
                total
                perPage
              }
            }
          }
        `;

        try {
          const variables = {
            page,
            first: this.pagination.per_page,
          };
          if (this.search.trim() !== "") {
            variables.search = this.search.trim();
          }

          const result = await executeQuery(query, variables);

          if (result.error) {
            this.error = result.error;
            this.purchaseDetails = [];
          } else if (result.purchaseDetails) {
            this.purchaseDetails = Array.isArray(result.purchaseDetails.data)
              ? result.purchaseDetails.data
              : [];

            const pInfo = result.purchaseDetails.paginatorInfo || {};
            this.pagination.current_page = pInfo.currentPage || 1;
            this.pagination.last_page = pInfo.lastPage || 1;
            this.pagination.total = pInfo.total || 0;
            this.pagination.per_page = pInfo.perPage || this.pagination.per_page;
          } else {
            this.purchaseDetails = [];
            this.error = "No purchase details found.";
          }
        } catch (err) {
          this.error = err.message || "Unknown error";
          this.purchaseDetails = [];
        } finally {
          this.loading = false;
        }
      },

      // Search handler
      searchDetails() {
        this.pagination.current_page = 1;
        this.fetchPurchaseDetails(1);
      },

      // Ganti halaman pagination
      changePage(page) {
        if (page < 1) page = 1;
        if (page > this.pagination.last_page) page = this.pagination.last_page;
        this.pagination.current_page = page;
        this.fetchPurchaseDetails(page);
      },

      // Konfirmasi delete
      confirmDelete(id) {
        this.detailToDelete = id;
        const modalEl = document.getElementById("deleteModal");
        this.deleteModalInstance = bootstrap.Modal.getOrCreateInstance(modalEl);
        this.deleteModalInstance.show();
      },

      // Hapus data
      async deleteDetail() {
        if (!this.detailToDelete) return;

        this.loading = true;
        this.error = null;

        const mutation = `
          mutation ($detail_id: ID!) {
            deletePurchaseDetail(detail_id: $detail_id) {
              detail_id
            }
          }
        `;

        try {
          const variables = { detail_id: this.detailToDelete };
          const result = await executeQuery(mutation, variables);

          if (result.error) {
            this.error = result.error;
            console.error("Delete error:", result);
          } else {
            if (this.deleteModalInstance) this.deleteModalInstance.hide();
            this.detailToDelete = null;
            this.fetchPurchaseDetails(this.pagination.current_page);
          }
        } catch (err) {
          this.error = err.message || "Unknown error";
        } finally {
          this.loading = false;
        }
      },

      // Init data
      init() {
        this.fetchPurchaseDetails();
      },
    };
  };
});
