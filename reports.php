<?php $activePage = 'reports'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reports – Aling Nena's</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<?php include 'partials/sidebar.php'; ?>

<main>
  <div class="page-header">
    <h1 class="page-title" style="margin-bottom:0">Reports</h1>
    <div class="range-btns">
      <button class="range-btn active" data-range="today"  onclick="setRange(this)">Today</button>
      <button class="range-btn"        data-range="week"   onclick="setRange(this)">This Week</button>
      <button class="range-btn"        data-range="month"  onclick="setRange(this)">This Month</button>
      <button class="range-btn"        data-range="all"    onclick="setRange(this)">All Time</button>
    </div>
  </div>

  <!-- Summary Cards -->
  <div class="summary-grid">
    <div class="card summary-card" style="border-top:4px solid var(--gold-dark)">
      <div class="s-icon">💰</div>
      <div class="s-value" id="totalSales" style="color:var(--gold-dark)">₱0.00</div>
      <div class="s-label">Total Sales</div>
    </div>
    <div class="card summary-card" style="border-top:4px solid var(--green)">
      <div class="s-icon">📈</div>
      <div class="s-value" id="totalProfit" style="color:var(--green)">₱0.00</div>
      <div class="s-label">Total Profit</div>
    </div>
    <div class="card summary-card" style="border-top:4px solid var(--blue)">
      <div class="s-icon">🧾</div>
      <div class="s-value" id="txCount" style="color:var(--blue)">0</div>
      <div class="s-label">Transactions</div>
    </div>
    <div class="card summary-card" style="border-top:4px solid #7a3da0">
      <div class="s-icon">📊</div>
      <div class="s-value" id="avgTx" style="color:#7a3da0">₱0.00</div>
      <div class="s-label">Avg Transaction</div>
    </div>
  </div>

  <div class="two-col">
    <!-- Top Products -->
    <div class="card" style="padding:20px">
      <div class="section-title">🏆 Top Selling Products</div>
      <div id="topProducts"><div class="no-results">No sales data yet</div></div>
    </div>

    <!-- Daily Breakdown -->
    <div class="card" style="padding:20px">
      <div class="section-title">📅 Sales by Day</div>
      <div id="dailyBreakdown"><div class="no-results">No sales data yet</div></div>
    </div>
  </div>

  <!-- Low Stock -->
  <div class="card" id="lowStockCard" style="padding:20px;margin-bottom:18px">
    <div class="section-title">⚠️ Low Stock Alert</div>
    <div id="lowStock"><div style="color:var(--green);font-size:13px;font-weight:700">✅ Loading…</div></div>
  </div>

  <!-- Transaction History -->
  <div class="card" style="padding:20px">
    <div class="section-title">🧾 Transaction History</div>
    <div style="overflow-x:auto">
      <table class="data-table">
        <thead>
          <tr><th>Date &amp; Time</th><th>Items</th><th>Total</th><th>Cash</th><th>Change</th></tr>
        </thead>
        <tbody id="txHistory">
          <tr><td colspan="5" class="no-results">No transactions yet</td></tr>
        </tbody>
      </table>
    </div>
    <div id="txMore" style="text-align:center;padding:12px;color:#999;font-size:12px;display:none"></div>
  </div>
</main>

<script src="assets/app.js"></script>
<script>
  let currentRange = 'today';
  let allProducts  = [];

  async function loadAll() {
    const [txs, products] = await Promise.all([
      api(`api/get_transactions.php?range=${currentRange}`),
      api('api/get_products.php')
    ]);
    allProducts = products;
    renderReports(txs, products);
  }

  function setRange(btn) {
    document.querySelectorAll('.range-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    currentRange = btn.dataset.range;
    loadAll();
  }

  function renderReports(txs, products) {
    // ── Summary ──
    const totalSales  = txs.reduce((s, t) => s + parseFloat(t.total), 0);
    const totalProfit = txs.reduce((s, t) => s + t.items.reduce((ss, it) => {
      return ss + (parseFloat(it.price) - parseFloat(it.cost)) * it.qty;
    }, 0), 0);
    const txCount = txs.length;
    const avgTx   = txCount ? totalSales / txCount : 0;

    document.getElementById('totalSales').textContent  = fmt(totalSales);
    document.getElementById('totalProfit').textContent = fmt(totalProfit);
    document.getElementById('txCount').textContent     = txCount;
    document.getElementById('avgTx').textContent       = fmt(avgTx);

    // ── Top Products ──
    const soldMap = {};
    txs.forEach(tx => tx.items.forEach(it => {
      soldMap[it.product_name] = (soldMap[it.product_name] || 0) + parseInt(it.qty);
    }));
    const top = Object.entries(soldMap).sort((a, b) => b[1] - a[1]).slice(0, 5);
    const topEl = document.getElementById('topProducts');
    if (top.length === 0) {
      topEl.innerHTML = '<div class="no-results">No sales data yet</div>';
    } else {
      const max = top[0][1];
      topEl.innerHTML = top.map(([name, qty], i) => `
        <div class="bar-row">
          <div class="bar-rank ${i === 0 ? 'first' : 'other'}">${i + 1}</div>
          <div class="bar-info">
            <div class="bar-name">${name}</div>
            <div class="bar-track"><div class="bar-fill gold" style="width:${Math.min(100,(qty/max)*100)}%"></div></div>
          </div>
          <span class="bar-qty">${qty} sold</span>
        </div>
      `).join('');
    }

    // ── Daily Breakdown ──
    const dailyMap = {};
    txs.forEach(tx => { dailyMap[tx.date] = (dailyMap[tx.date] || 0) + parseFloat(tx.total); });
    const daily = Object.entries(dailyMap).sort((a, b) => b[0] > a[0] ? 1 : -1).slice(0, 7);
    const dailyEl = document.getElementById('dailyBreakdown');
    if (daily.length === 0) {
      dailyEl.innerHTML = '<div class="no-results">No sales data yet</div>';
    } else {
      const maxD = daily[0][1];
      dailyEl.innerHTML = daily.map(([date, amount]) => `
        <div class="bar-row">
          <div class="bar-info">
            <div class="bar-name">${date}</div>
            <div class="bar-track"><div class="bar-fill green" style="width:${Math.min(100,(amount/maxD)*100)}%"></div></div>
          </div>
          <span class="bar-qty" style="color:var(--green)">${fmt(amount)}</span>
        </div>
      `).join('');
    }

    // ── Low Stock ──
    const lowStock = products.filter(p => p.stock <= 5).sort((a, b) => a.stock - b.stock);
    const lowEl    = document.getElementById('lowStock');
    const cardEl   = document.getElementById('lowStockCard');
    if (lowStock.length === 0) {
      lowEl.innerHTML = '<div style="color:var(--green);font-size:13px;font-weight:700">✅ All products are well-stocked!</div>';
      cardEl.style.border = 'none';
    } else {
      cardEl.style.border = '2px solid #fdd86e';
      lowEl.innerHTML = `<div class="stock-chips">${lowStock.map(p => `
        <div class="stock-chip ${p.stock == 0 ? 'out' : 'low'}">
          <span class="chip-name">${p.name}</span>
          <span class="chip-qty">${p.stock == 0 ? 'OUT' : p.stock + ' left'}</span>
        </div>
      `).join('')}</div>`;
    }

    // ── Transaction History ──
    const tbody  = document.getElementById('txHistory');
    const moreEl = document.getElementById('txMore');
    if (txs.length === 0) {
      tbody.innerHTML = '<tr><td colspan="5" class="no-results">No transactions in this period</td></tr>';
      moreEl.style.display = 'none';
    } else {
      const shown = txs.slice(0, 20);
      tbody.innerHTML = shown.map((tx, i) => `
        <tr>
          <td style="color:var(--muted)">${tx.time}</td>
          <td>${tx.items.map(it => `${it.product_name} x${it.qty}`).join(', ')}</td>
          <td style="font-weight:800;color:var(--gold-dark)">${fmt(tx.total)}</td>
          <td>${fmt(tx.cash)}</td>
          <td style="color:var(--green);font-weight:700">${fmt(tx.change)}</td>
        </tr>
      `).join('');
      if (txs.length > 20) {
        moreEl.style.display = 'block';
        moreEl.textContent   = `Showing latest 20 of ${txs.length} transactions`;
      } else {
        moreEl.style.display = 'none';
      }
    }
  }

  loadAll();
</script>
</body>
</html>
