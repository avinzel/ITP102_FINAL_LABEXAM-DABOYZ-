<?php $activePage = 'pos'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Point of Sale – Aling Nena's</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<?php include 'partials/sidebar.php'; ?>

<main>
  <h1 class="page-title">Point of Sale</h1>

  <div class="pos-layout">

    <!-- ── Product Grid ── -->
    <div>
      <div class="filter-bar">
        <div class="search-wrap">
          <span class="search-icon">🔍</span>
          <input type="text" id="searchInput" class="input" placeholder="Search products…" oninput="filterProducts()">
        </div>
        <select id="categoryFilter" class="select" style="width:auto" onchange="filterProducts()">
          <option value="All">All</option>
          <option>Noodles</option><option>Snacks</option><option>Drinks</option>
          <option>Beverages</option><option>Dairy</option><option>Household</option>
          <option>Personal Care</option><option>Tobacco</option><option>Other</option>
        </select>
      </div>

      <div class="product-grid" id="productGrid">
        <div class="no-results">Loading products…</div>
      </div>
    </div>

    <!-- ── Cart Panel ── -->
    <div class="card cart-panel">
      <div class="cart-title">
        🧾 Cart <span class="cart-badge" id="cartBadge" style="display:none">0</span>
      </div>

      <div class="cart-items" id="cartItems">
        <div class="cart-empty">Tap a product to add</div>
      </div>

      <div class="cart-footer">
        <div class="total-row">
          <span class="total-label">Total</span>
          <span class="total-value" id="cartTotal">₱0.00</span>
        </div>

        <label class="form-label">Cash Tendered</label>
        <input type="number" id="cashInput" class="input" placeholder="0.00" style="font-size:15px;font-weight:800;margin-bottom:8px" oninput="updateChange()">

        <div id="changeBox" style="display:none" class="change-box ok" style="margin-bottom:10px">
          <span class="change-label">Change</span>
          <span class="change-value" id="changeValue">₱0.00</span>
        </div>

        <button class="btn-checkout" onclick="checkout()">Checkout ✓</button>
        <button class="btn btn-ghost" id="clearBtn" onclick="clearCart()" style="width:100%;margin-top:8px;display:none">Clear Cart</button>
      </div>
    </div>
  </div>
</main>

<!-- ── Receipt Modal ── -->
<div class="modal-overlay" id="receiptModal" style="display:none">
  <div class="modal-box" style="max-width:340px">
    <div class="receipt-header">
      <div style="font-size:32px;margin-bottom:6px">🏪</div>
      <div class="receipt-store">Aling Nena's</div>
      <div class="receipt-sub">OFFICIAL RECEIPT</div>
      <div class="receipt-time" id="receiptTime"></div>
    </div>
    <hr class="receipt-divider">
    <div id="receiptItems"></div>
    <hr class="receipt-divider">
    <div class="receipt-row receipt-total"><span>Total</span><span id="rTotal" style="color:var(--gold-dark)"></span></div>
    <div class="receipt-row"><span>Cash</span><span id="rCash"></span></div>
    <div class="receipt-row receipt-change"><span>Change</span><span id="rChange"></span></div>
    <div class="receipt-thanks">Salamat po! Come again 😊</div>
    <button class="btn btn-primary" style="width:100%;padding:12px" onclick="closeModal('receiptModal')">Close</button>
  </div>
</div>

<script src="assets/app.js"></script>
<script>
  let allProducts = [];
  let cart = [];

  // ── Load products ──
  async function loadProducts() {
    allProducts = await api('api/get_products.php');
    renderProducts();
  }

  function filterProducts() {
    renderProducts();
  }

  function renderProducts() {
    const search   = document.getElementById('searchInput').value.toLowerCase();
    const category = document.getElementById('categoryFilter').value;
    const grid     = document.getElementById('productGrid');

    const filtered = allProducts.filter(p =>
      p.stock > 0 &&
      (category === 'All' || p.category === category) &&
      p.name.toLowerCase().includes(search)
    );

    if (filtered.length === 0) {
      grid.innerHTML = '<div class="no-results">No products found</div>';
      return;
    }

    grid.innerHTML = filtered.map(p => `
      <button class="product-card" onclick="addToCart(${p.id})">
        <div class="emoji">${categoryEmoji(p.category)}</div>
        <div class="pname">${p.name}</div>
        <div class="pprice">${fmt(p.price)}</div>
        <div class="pstock ${p.stock <= 5 ? 'low' : 'ok'}">Stock: ${p.stock}</div>
      </button>
    `).join('');
  }

  // ── Cart logic ──
  function addToCart(productId) {
    const product = allProducts.find(p => p.id == productId);
    if (!product) return;

    const existing = cart.find(x => x.id == productId);
    if (existing) {
      if (existing.qty >= product.stock) {
        showToast(`Only ${product.stock} left in stock!`, 'error'); return;
      }
      existing.qty++;
    } else {
      cart.push({ ...product, qty: 1 });
    }
    renderCart();
  }

  function updateQty(id, delta) {
    const item = cart.find(x => x.id == id);
    if (!item) return;
    item.qty += delta;
    if (item.qty <= 0) cart = cart.filter(x => x.id != id);
    renderCart();
  }

  function removeFromCart(id) {
    cart = cart.filter(x => x.id != id);
    renderCart();
  }

  function clearCart() {
    cart = [];
    renderCart();
  }

  function renderCart() {
    const container = document.getElementById('cartItems');
    const badge     = document.getElementById('cartBadge');
    const clearBtn  = document.getElementById('clearBtn');

    if (cart.length === 0) {
      container.innerHTML = '<div class="cart-empty">Tap a product to add</div>';
      badge.style.display = 'none';
      clearBtn.style.display = 'none';
    } else {
      badge.textContent    = cart.length;
      badge.style.display  = 'inline';
      clearBtn.style.display = 'block';
      container.innerHTML  = cart.map(item => `
        <div class="cart-row">
          <div class="cinfo">
            <div class="cname">${item.name}</div>
            <div class="cprice">${fmt(item.price * item.qty)}</div>
          </div>
          <button class="qty-btn" onclick="updateQty(${item.id}, -1)">${ICONS.minus}</button>
          <span class="cqty">${item.qty}</span>
          <button class="qty-btn" onclick="updateQty(${item.id}, 1)">${ICONS.plus}</button>
          <button class="del-btn" onclick="removeFromCart(${item.id})">${ICONS.trash}</button>
        </div>
      `).join('');
    }

    const total = cart.reduce((s, x) => s + x.price * x.qty, 0);
    document.getElementById('cartTotal').textContent = fmt(total);
    updateChange();
  }

  function updateChange() {
    const total    = cart.reduce((s, x) => s + x.price * x.qty, 0);
    const cash     = parseFloat(document.getElementById('cashInput').value) || 0;
    const changeEl = document.getElementById('changeBox');
    const changeV  = document.getElementById('changeValue');

    if (cash > 0) {
      const change = cash - total;
      changeEl.style.display = 'flex';
      changeEl.className = `change-box ${change >= 0 ? 'ok' : 'bad'}`;
      changeV.textContent = change >= 0 ? fmt(change) : 'Insufficient';
    } else {
      changeEl.style.display = 'none';
    }
  }

  // ── Checkout ──
  async function checkout() {
    const total = cart.reduce((s, x) => s + x.price * x.qty, 0);
    const cash  = parseFloat(document.getElementById('cashInput').value) || 0;

    if (cart.length === 0)  return showToast('Cart is empty!', 'error');
    if (cash < total)       return showToast('Insufficient cash!', 'error');

    const result = await api('api/checkout.php', {
      items: cart,
      total,
      cash,
      change: cash - total
    });

    if (result.error) return showToast(result.error, 'error');

    // Show receipt
    document.getElementById('receiptTime').textContent = new Date().toLocaleString('en-PH', { timeZone: 'Asia/Manila' });
    document.getElementById('receiptItems').innerHTML = cart.map(item =>
      `<div class="receipt-row"><span>${item.name} x${item.qty}</span><span style="font-weight:700">${fmt(item.price * item.qty)}</span></div>`
    ).join('');
    document.getElementById('rTotal').textContent  = fmt(total);
    document.getElementById('rCash').textContent   = fmt(cash);
    document.getElementById('rChange').textContent = fmt(cash - total);
    openModal('receiptModal');

    // Reset
    cart = [];
    document.getElementById('cashInput').value = '';
    renderCart();
    loadProducts(); // refresh stock
    showToast('Transaction successful! 🎉');
  }

  loadProducts();
</script>
</body>
</html>
