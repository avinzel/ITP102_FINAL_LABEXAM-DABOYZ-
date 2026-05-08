<?php $activePage = 'products'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Products – Quick Stock</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<?php include 'partials/sidebar.php'; ?>

<main>
  <div class="page-header">
    <h1 class="page-title" style="margin-bottom:0">Products</h1>
    <button class="btn btn-primary" onclick="openAddModal()">+ Add Product</button>
  </div>

  <div class="filter-bar">
    <div class="search-wrap">
      <span class="search-icon">🔍</span>
      <input type="text" id="searchInput" class="input" placeholder="Search products…" oninput="renderTable()">
    </div>
    <select id="categoryFilter" class="select" style="width:auto" onchange="renderTable()">
      <option value="All">All</option>
      <option>Noodles</option><option>Snacks</option><option>Drinks</option>
      <option>Beverages</option><option>Dairy</option><option>Household</option>
      <option>Personal Care</option><option>Tobacco</option><option>Other</option>
    </select>
  </div>

  <div class="card table-wrap">
    <table class="data-table">
      <thead>
        <tr>
          <th>Product</th><th>Category</th><th>Price</th><th>Cost</th><th>Stock</th><th>Status</th><th>Actions</th>
        </tr>
      </thead>
      <tbody id="productsBody">
        <tr><td colspan="7" class="no-results">Loading…</td></tr>
      </tbody>
    </table>
  </div>
</main>

<!-- ── Add / Edit Modal ── -->
<div class="modal-overlay" id="productModal" style="display:none">
  <div class="modal-box">
    <div class="modal-header">
      <div class="modal-title" id="modalTitle">Add Product</div>
      <button class="modal-close" onclick="closeModal('productModal')">${ICONS_CLOSE}</button>
    </div>
    <input type="hidden" id="formId">
    <div class="form-group">
      <label class="form-label">Product Name</label>
      <input type="text" id="formName" class="input" placeholder="e.g. Lucky Me Pancit Canton">
    </div>
    <div class="form-group">
      <label class="form-label">Selling Price (₱)</label>
      <input type="number" id="formPrice" class="input" placeholder="0.00" min="0" step="0.01">
    </div>
    <div class="form-group">
      <label class="form-label">Cost Price (₱)</label>
      <input type="number" id="formCost" class="input" placeholder="0.00" min="0" step="0.01">
    </div>
    <div class="form-group">
      <label class="form-label">Stock Quantity</label>
      <input type="number" id="formStock" class="input" placeholder="0" min="0">
    </div>
    <div class="form-group">
      <label class="form-label">Category</label>
      <select id="formCategory" class="select">
        <option>Noodles</option><option>Snacks</option><option>Drinks</option>
        <option>Beverages</option><option>Dairy</option><option>Household</option>
        <option>Personal Care</option><option>Tobacco</option><option>Other</option>
      </select>
    </div>
    <button class="btn btn-primary" style="width:100%;padding:12px;margin-top:4px" onclick="saveProduct()">Save Product</button>
  </div>
</div>

<!-- ── Restock Modal ── -->
<div class="modal-overlay" id="restockModal" style="display:none">
  <div class="modal-box" style="max-width:360px">
    <div class="modal-header">
      <div class="modal-title">Restock Product</div>
      <button class="modal-close" onclick="closeModal('restockModal')">✕</button>
    </div>
    <div style="text-align:center;margin-bottom:16px">
      <div style="font-size:40px;margin-bottom:8px" id="restockEmoji"></div>
      <div id="restockName" style="font-weight:800;font-size:15px"></div>
      <div id="restockCurrent" style="font-size:13px;color:var(--muted);margin-top:4px"></div>
    </div>
    <input type="hidden" id="restockId">
    <label class="form-label">Quantity to Add</label>
    <input type="number" id="restockQty" class="input" placeholder="Enter quantity" min="1" step="1" style="font-size:16px;font-weight:800;text-align:center;margin-bottom:14px">
    <button class="btn btn-success" style="width:100%;padding:12px" onclick="doRestock()">✓ Confirm Restock</button>
  </div>
</div>

<!-- ── Delete Modal ── -->
<div class="modal-overlay" id="deleteModal" style="display:none">
  <div class="modal-box" style="max-width:360px;text-align:center">
    <div style="font-size:48px;margin-bottom:12px">🗑️</div>
    <p style="font-weight:700;margin-bottom:6px">Are you sure you want to remove:</p>
    <p id="deleteProductName" style="color:var(--gold-dark);font-weight:800;font-size:16px;margin-bottom:20px"></p>
    <p style="font-size:12px;color:#999;margin-bottom:20px">This action cannot be undone.</p>
    <input type="hidden" id="deleteId">
    <div style="display:flex;gap:10px">
      <button class="btn btn-ghost" style="flex:1;padding:12px" onclick="closeModal('deleteModal')">Cancel</button>
      <button class="btn btn-danger" style="flex:1;padding:12px" onclick="doDelete()">Remove</button>
    </div>
  </div>
</div>

<script src="assets/app.js"></script>
<script>
  // Inline close icon since we can't use template literals with PHP mixed
  document.querySelector('#productModal .modal-close').innerHTML =
    '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>';

  // Block negative values on number inputs via keyboard/paste
  document.querySelectorAll('input[type="number"]').forEach(input => {
    input.addEventListener('input', function () {
      const min = parseFloat(this.min);
      if (!isNaN(min) && parseFloat(this.value) < min) {
        this.value = min;
      }
    });
  });

  let allProducts = [];

  async function loadProducts() {
    allProducts = await api('api/get_products.php');
    renderTable();
  }

  function renderTable() {
    const search   = document.getElementById('searchInput').value.toLowerCase();
    const category = document.getElementById('categoryFilter').value;

    const filtered = allProducts.filter(p =>
      (category === 'All' || p.category === category) &&
      p.name.toLowerCase().includes(search)
    );

    const tbody = document.getElementById('productsBody');
    if (filtered.length === 0) {
      tbody.innerHTML = '<tr><td colspan="7" class="no-results">No products found</td></tr>';
      return;
    }

    const stockTag = (p) => {
      if (p.stock == 0) return '<span class="tag tag-out">Out of Stock</span>';
      if (p.stock <= 5) return '<span class="tag tag-low">Low Stock</span>';
      return '<span class="tag tag-in">In Stock</span>';
    };

    tbody.innerHTML = filtered.map(p => `
      <tr>
        <td><strong>${categoryEmoji(p.category)} ${p.name}</strong></td>
        <td><span class="tag tag-category">${p.category}</span></td>
        <td style="font-weight:800;color:var(--gold-dark)">${fmt(p.price)}</td>
        <td style="color:var(--muted)">${fmt(p.cost)}</td>
        <td style="font-weight:700">${p.stock}</td>
        <td>${stockTag(p)}</td>
        <td>
          <div style="display:flex;gap:6px">
            <button class="btn btn-icon btn-blue"  onclick="openEditModal(${p.id})" title="Edit">✏️</button>
            <button class="btn btn-icon btn-green" onclick="openRestockModal(${p.id})" title="Restock">📦</button>
            <button class="btn btn-icon btn-red"   onclick="openDeleteModal(${p.id})" title="Delete">🗑️</button>
          </div>
        </td>
      </tr>
    `).join('');
  }

  // ── Add / Edit ──
  function openAddModal() {
    document.getElementById('modalTitle').textContent = 'Add Product';
    document.getElementById('formId').value    = '';
    document.getElementById('formName').value  = '';
    document.getElementById('formPrice').value = '';
    document.getElementById('formCost').value  = '';
    document.getElementById('formStock').value = '';
    document.getElementById('formCategory').value = 'Snacks';
    openModal('productModal');
  }

  function openEditModal(id) {
    const p = allProducts.find(x => x.id == id);
    if (!p) return;
    document.getElementById('modalTitle').textContent  = 'Edit Product';
    document.getElementById('formId').value            = p.id;
    document.getElementById('formName').value          = p.name;
    document.getElementById('formPrice').value         = p.price;
    document.getElementById('formCost').value          = p.cost;
    document.getElementById('formStock').value         = p.stock;
    document.getElementById('formCategory').value      = p.category;
    openModal('productModal');
  }

  async function saveProduct() {
    const id    = document.getElementById('formId').value;
    const name  = document.getElementById('formName').value.trim();
    const price = parseFloat(document.getElementById('formPrice').value);
    const cost  = parseFloat(document.getElementById('formCost').value) || 0;
    const stock = parseInt(document.getElementById('formStock').value);
    const cat   = document.getElementById('formCategory').value;

    if (!name)              return showToast('Product name is required!', 'error');
    if (isNaN(price))       return showToast('Valid price is required!', 'error');
    if (price < 0)          return showToast('Price cannot be negative!', 'error');
    if (cost < 0)           return showToast('Cost cannot be negative!', 'error');
    if (isNaN(stock))       return showToast('Valid stock quantity is required!', 'error');
    if (stock < 0)          return showToast('Stock cannot be negative!', 'error');

    const result = await api('api/save_product.php', { id: id ? +id : 0, name, price, cost, stock, category: cat });
    if (result.error) return showToast(result.error, 'error');

    showToast(result.message);
    closeModal('productModal');
    loadProducts();
  }

  // ── Restock ──
  function openRestockModal(id) {
    const p = allProducts.find(x => x.id == id);
    if (!p) return;
    document.getElementById('restockId').value         = p.id;
    document.getElementById('restockEmoji').textContent = categoryEmoji(p.category);
    document.getElementById('restockName').textContent  = p.name;
    document.getElementById('restockCurrent').textContent = `Current stock: ${p.stock}`;
    document.getElementById('restockQty').value         = '';
    openModal('restockModal');
  }

  async function doRestock() {
    const id  = document.getElementById('restockId').value;
    const qty = parseInt(document.getElementById('restockQty').value);
    if (!qty || qty <= 0) return showToast('Enter a valid quantity!', 'error');

    const result = await api('api/restock_product.php', { id: +id, qty });
    if (result.error) return showToast(result.error, 'error');

    showToast(result.message);
    closeModal('restockModal');
    loadProducts();
  }

  // ── Delete ──
  function openDeleteModal(id) {
    const p = allProducts.find(x => x.id == id);
    if (!p) return;
    document.getElementById('deleteId').value = p.id;
    document.getElementById('deleteProductName').textContent = p.name;
    openModal('deleteModal');
  }

  async function doDelete() {
    const id = document.getElementById('deleteId').value;
    const result = await api('api/delete_product.php', { id: +id });
    if (result.error) return showToast(result.error, 'error');

    showToast(result.message, 'info');
    closeModal('deleteModal');
    loadProducts();
  }

  loadProducts();
</script>
</body>
</html>