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
      console.log("GraphQL Response:", data);

      if (data.errors && data.errors.length) {
        // gabungkan semua pesan error agar mudah dibaca
        const msg = data.errors.map(e => e.message).join(", ");
        return { error: msg };
      }
      return data.data || {};
    } catch (error) {
      console.error("GraphQL Error:", error);
      return { error: error.message || "Network error" };
    }
  }

  // Format angka ke Rupiah (display)
  function formatRupiahDisplay(value) {
    if (value === null || value === undefined || value === "") return "-";
    const number = Number(value);
    if (Number.isNaN(number)) return "-";

    // gunakan Intl agar aman
    try {
      return new Intl.NumberFormat("id-ID", {
        style: "currency",
        currency: "IDR",
        maximumFractionDigits: 0,
      }).format(number);
    } catch {
      // fallback manual sederhana
      return "Rp " + String(Math.round(number)).replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }
  }

  window.productData = function () {
    return {
      products: [],
      loading: false,
      error: null,
      search: "",
      pagination: {
        current_page: 1,
        last_page: 1,
        per_page: 10,
        total: 0,
      },
      productToDelete: null,
      deleteModalInstance: null,

      // dipakai di Blade untuk render nomor halaman (windowing)
      pagesWindow() {
        const total = this.pagination.last_page || 1;
        const current = this.pagination.current_page || 1;
        const windowSize = 5; // jumlah tombol halaman yang ditampilkan
        const half = Math.floor(windowSize / 2);

        let start = Math.max(1, current - half);
        let end = Math.min(total, start + windowSize - 1);
        // geser start jika di ujung akhir
        start = Math.max(1, end - windowSize + 1);

        const pages = [];
        for (let i = start; i <= end; i++) pages.push(i);
        return pages;
      },

      formatRupiah(value) {
        return formatRupiahDisplay(value);
      },

      async fetchProducts(page = 1) {
        this.loading = true;
        this.error = null;

        const query = `
          query ($search: String, $page: Int, $first: Int) {
            products(search: $search, page: $page, first: $first) {
              data {
                product_id
                product_code
                product_name
                category {
                  category_id
                  category_name
                }
                stock
                purchase_price
                selling_price
                wholesale_price
                wholesale_min_quantity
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
            this.products = [];
          } else if (result.products) {
            this.products = Array.isArray(result.products.data) ? result.products.data : [];
            const pInfo = result.products.paginatorInfo || {};
            this.pagination.current_page = pInfo.currentPage || 1;
            this.pagination.last_page = pInfo.lastPage || 1;
            this.pagination.total = pInfo.total || 0;
            this.pagination.per_page = pInfo.perPage || this.pagination.per_page;
          } else {
            this.products = [];
            this.error = "No products data found.";
          }
        } catch (err) {
          this.error = err.message || "Unknown error";
          this.products = [];
        } finally {
          this.loading = false;
        }
      },

      searchProducts() {
        this.pagination.current_page = 1;
        this.fetchProducts(1);
      },

      changePage(page) {
        if (page < 1) page = 1;
        if (page > this.pagination.last_page) page = this.pagination.last_page;
        this.pagination.current_page = page;
        this.fetchProducts(page);
      },

      confirmDelete(id) {
        this.productToDelete = id;
        const modalEl = document.getElementById("deleteModal");
        this.deleteModalInstance = bootstrap.Modal.getOrCreateInstance(modalEl);
        this.deleteModalInstance.show();
      },

      async deleteProduct() {
        if (!this.productToDelete) return;

        this.loading = true;
        this.error = null;

        const mutation = `
          mutation ($product_id: ID!) {
            deleteProduct(product_id: $product_id) {
              product_id
            }
          }
        `;

        try {
          const variables = { product_id: this.productToDelete };
          const result = await executeQuery(mutation, variables);

          if (result.error) {
            this.error = result.error;
          } else {
            // tutup modal & refresh list
            if (this.deleteModalInstance) this.deleteModalInstance.hide();
            this.productToDelete = null;
            this.fetchProducts(this.pagination.current_page);
          }
        } catch (err) {
          this.error = err.message || "Unknown error";
        } finally {
          this.loading = false;
        }
      },

      // placeholder kalau nanti kamu mau load form edit via AJAX/GraphQL
      loadEditForm(productId) {
        const container = document.getElementById("editProductContent");
        if (container) {
          container.innerHTML = `<div class="text-center text-muted">Load form for product #${productId} ...</div>`;
          // TODO: fetch detail dan render form edit di sini
        }
      }
    };
  };
});
