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
      if (data.errors && data.errors.length) {
        return { data: null, error: data.errors.map(e => e.message).join(", ") };
      }
      return { data: data.data || {}, error: null };
    } catch (error) {
      return { data: null, error: error.message || "Network error" };
    }
  }

  function formatRupiahDisplay(value) {
    if (value === null || value === undefined || value === "") return "-";
    const number = Number(value);
    if (Number.isNaN(number)) return "-";
    return new Intl.NumberFormat("id-ID", { style: "currency", currency: "IDR", maximumFractionDigits: 0 }).format(number);
  }

  window.saleData = function () {
    return {
      sales: [],
      customers: [],
      users: [],
      products: [],
      loading: false,
      error: null,
      search: "",
      saleToDelete: null,
      deleteModalInstance: null,
      detailSale: null,

      editForm: {
        sale_id: null,
        customer_id: null,
        user_id: null,
        date: "",
        total: 0,
        payment_status: "unpaid",
        paid_amount: 0,
        due_date: "",
        sale_type: "eceran",
        payment_method: "cash",
        note: "",
      },

      items: [],
      total: 0,

      async fetchMasters() {
        const query = `
          query {
            customers { customer_id name }
            users { user_id username }
            products { product_id product_name selling_price wholesale_price }
          }
        `;
        try {
          const result = await executeQuery(query);
          if (!result.error) {
            this.customers = result.data.customers || [];
            this.users = result.data.users || [];
            this.products = result.data.products || [];
          }
        } catch (err) {
          this.error = err.message;
        }
      },

      addItem() {
        this.items.push({ product_id: "", quantity: 1, price: 0, subtotal: 0 });
        this.updateTotal();
      },

      removeItem(index) {
        this.items.splice(index, 1);
        this.updateTotal();
      },

      updateItemPrice(index) {
        const selected = this.products.find(p => p.product_id === this.items[index].product_id);
        if (selected) {
          const type = this.editForm.sale_type;
          this.items[index].price = type === "grosir" ? selected.wholesale_price : selected.selling_price;
          this.updateSubtotal(index);
        }
      },

      watchSaleType() {
        // update semua item jika sale_type berubah
        this.items.forEach((item, index) => this.updateItemPrice(index));
      },

      updateSubtotal(index) {
        const item = this.items[index];
        item.subtotal = (item.quantity || 0) * (item.price || 0);
        this.updateTotal();
      },

      updateTotal() {
        this.total = this.items.reduce((sum, i) => sum + (i.subtotal || 0), 0);
      },

      resetForm() {
        this.editForm = {
          sale_id: null,
          customer_id: null,
          user_id: null,
          date: "",
          total: 0,
          payment_status: "unpaid",
          paid_amount: 0,
          due_date: "",
          sale_type: "eceran",
          payment_method: "cash",
          note: "",
        };
        this.items = [];
        this.addItem();
      },

      async submitCreateForm() {
        try {
          const res = await fetch("/sales", {
            method: "POST",
            headers: {
              "Content-Type": "application/json",
              "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content,
            },
            body: JSON.stringify({ ...this.editForm, items: this.items }),
          });
          if (!res.ok) throw new Error("Failed to create sale");
          await this.fetchSales();
          this.resetForm();
          const modalEl = document.getElementById("createSaleModal");
          bootstrap.Modal.getInstance(modalEl)?.hide();
        } catch (err) {
          this.error = err.message;
        }
      },

      init() {
        this.fetchMasters();
        this.addItem();
      },

      formatRupiah(value) { return formatRupiahDisplay(value); }
    };
  };
});
