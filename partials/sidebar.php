<?php
// Usage: include 'partials/sidebar.php';
// Set $activePage before including: $activePage = 'pos' | 'products' | 'reports';
$activePage = $activePage ?? 'pos';
?>
<nav class="sidebar">
  <div class="sidebar-brand">
    <div class="store-icon">🏪</div>
    <div class="store-name">QuickStock</div>
    <div class="store-sub">SARI-SARI STORE</div>
  </div>

  <a href="index.php"    class="nav-btn <?= $activePage === 'pos'      ? 'active' : '' ?>">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
    Point of Sale
  </a>
  <a href="products.php" class="nav-btn <?= $activePage === 'products'  ? 'active' : '' ?>">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 01-8 0"/></svg>
    Products
  </a>
  <a href="reports.php"  class="nav-btn <?= $activePage === 'reports'   ? 'active' : '' ?>">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
    Reports
  </a>
</nav>
