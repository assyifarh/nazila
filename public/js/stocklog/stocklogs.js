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

  // Format angka ke Rupiah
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

  // === Stock Log Alpine Component ===
  window.stockLogData = function () {
    return {
      stockLogs: [],
      loading: false,
      error: null,
      stockLogToDelete: null,
      deleteModalInstance: null,
      search: "", // buat input pencarian
      quantity_change: 1,
      change_type: "",

      formatRupiah(value) {
        return formatRupiahDisplay(value);
      },

      // Fungsi update otomatis negatif untuk sale
      updateQuantitySign() {
        let val = Math.abs(this.quantity_change || 0);
        if (this.change_type === "sale") {
          this.quantity_change = -val;
        } else {
          this.quantity_change = val;
        }
      },

      async fetchStockLogs() {
        this.loading = true;
        this.error = null;

        const query = `
          query ($search: String) {
            stockLogs(search: $search) {
              log_id
              change_type
              quantity_change
              date
              note
              activity_date
              created_at
              product {
                product_id
                product_name
                product_code
              }
            }
          }
        `;

        try {
          const variables = {
            search: this.search && this.search.trim() !== "" ? this.search.trim() : null
          };

          const result = await executeQuery(query, variables);

          if (result.error) {
            this.error = result.error;
            this.stockLogs = [];
          } else if (result.stockLogs) {
            this.stockLogs = Array.isArray(result.stockLogs) ? result.stockLogs : [];
          } else {
            this.stockLogs = [];
            this.error = "No stock logs data found.";
          }
        } catch (err) {
          this.error = err.message || "Unknown error";
          this.stockLogs = [];
        } finally {
          this.loading = false;
        }
      },

      confirmDelete(id) {
        this.stockLogToDelete = id;
        const modalEl = document.getElementById("deleteModal");
        this.deleteModalInstance = bootstrap.Modal.getOrCreateInstance(modalEl);
        this.deleteModalInstance.show();
      },

      async deleteStockLog() {
        if (!this.stockLogToDelete) return;

        this.loading = true;
        this.error = null;

        const mutation = `
          mutation ($log_id: ID!) {
            deleteStockLog(log_id: $log_id) {
              log_id
            }
          }
        `;

        try {
          const variables = { log_id: this.stockLogToDelete };
          const result = await executeQuery(mutation, variables);

          if (result.error) {
            this.error = result.error;
          } else {
            if (this.deleteModalInstance) this.deleteModalInstance.hide();
            this.stockLogToDelete = null;
            this.fetchStockLogs();
          }
        } catch (err) {
          this.error = err.message || "Unknown error";
        } finally {
          this.loading = false;
        }
      },

      loadDetail(stockLogId) {
        const container = document.getElementById("detailStockLogContent");
        if (container) {
          container.innerHTML = `<div class="text-center text-muted">Load detail for stock log #${stockLogId} ...</div>`;
          // TODO: fetch detail by ID
        }
      }
    };
  };

  // Bind event search input biar real-time
  const searchInput = document.getElementById("searchStockLogs");
  if (searchInput) {
    searchInput.addEventListener("input", function () {
      const alpineCmp = Alpine.store("stockLogs"); // kalau pakai Alpine.store
      if (alpineCmp) {
        alpineCmp.search = this.value;
        alpineCmp.fetchStockLogs();
      }
    });
  }

  // === Bind input modal Create Stock Log ===
  const quantityInput = document.getElementById("quantity_change");
  const changeTypeInput = document.getElementById("change_type");

  if (quantityInput && changeTypeInput) {
    function updateQuantitySign() {
      let val = Math.abs(Number(quantityInput.value) || 0);
      if (changeTypeInput.value === "sale") {
        quantityInput.value = -val;
      } else {
        quantityInput.value = val;
      }
    }

    changeTypeInput.addEventListener("change", updateQuantitySign);
    quantityInput.addEventListener("input", updateQuantitySign);
  }
});
