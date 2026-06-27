<?php
// ============================================================
//  admin/pages/dashboard.php
// ============================================================
$db = getDB();

$totalProducts = $db->query("SELECT COUNT(*) FROM products")->fetchColumn();
$totalUsers    = $db->query("SELECT COUNT(*) FROM users WHERE role='user'")->fetchColumn();
$totalOrders   = $db->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$totalRevenue  = $db->query("SELECT COALESCE(SUM(total),0) FROM orders")->fetchColumn();

$recentOrders = $db->query("
    SELECT o.*, u.name AS user_name
    FROM orders o JOIN users u ON u.id = o.user_id
    ORDER BY o.order_date DESC LIMIT 5
")->fetchAll();

$lowStock = $db->query("SELECT * FROM products WHERE stock <= 3 ORDER BY stock ASC LIMIT 5")->fetchAll();
?>

<div class="admin-topbar">
  <h1>Dashboard</h1>
  <a href="index.php?page=product_add" class="btn btn-gold btn-sm">+ Add Product</a>
</div>

<div class="admin-content">

  <!-- Stats -->
  <div class="admin-stats">
    <div class="stat-card" style="animation-delay:.0s">
      <div class="stat-label">Total Revenue</div>
      <div class="stat-value">$<?= number_format($totalRevenue, 0) ?></div>
      <div class="stat-sub">All time</div>
    </div>
    <div class="stat-card" style="animation-delay:.08s">
      <div class="stat-label">Orders</div>
      <div class="stat-value" data-count="<?= $totalOrders ?>"><?= $totalOrders ?></div>
      <div class="stat-sub">Total orders</div>
    </div>
    <div class="stat-card" style="animation-delay:.16s">
      <div class="stat-label">Products</div>
      <div class="stat-value" data-count="<?= $totalProducts ?>"><?= $totalProducts ?></div>
      <div class="stat-sub">In catalog</div>
    </div>
    <div class="stat-card" style="animation-delay:.24s">
      <div class="stat-label">Customers</div>
      <div class="stat-value" data-count="<?= $totalUsers ?>"><?= $totalUsers ?></div>
      <div class="stat-sub">Registered users</div>
    </div>
  </div>

  <div style="display:grid;grid-template-columns:1fr 1fr;gap:28px;align-items:start;">

    <!-- Recent Orders -->
    <div>
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
        <div style="font-family:var(--font-display);font-size:1.3rem;font-weight:300;">Recent Orders</div>
        <a href="index.php?page=orders" style="font-size:11px;color:var(--gold);">View All →</a>
      </div>
      <table class="admin-table">
        <thead>
          <tr>
            <th>#</th>
            <th>Customer</th>
            <th>Total</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($recentOrders)): ?>
          <tr><td colspan="4" style="text-align:center;color:var(--grey);padding:24px;">No orders yet.</td></tr>
          <?php else: ?>
          <?php foreach ($recentOrders as $order): ?>
          <tr>
            <td style="color:var(--grey);">#<?= str_pad($order['id'],4,'0',STR_PAD_LEFT) ?></td>
            <td><?= htmlspecialchars($order['user_name']) ?></td>
            <td style="color:var(--gold);">$<?= number_format($order['total'],2) ?></td>
            <td><span class="order-status status-<?= $order['status'] ?>"><?= ucfirst($order['status']) ?></span></td>
          </tr>
          <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <!-- Low Stock Alerts -->
    <div>
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
        <div style="font-family:var(--font-display);font-size:1.3rem;font-weight:300;">Low Stock Alerts</div>
        <a href="index.php?page=products" style="font-size:11px;color:var(--gold);">Manage →</a>
      </div>
      <table class="admin-table">
        <thead>
          <tr><th>Product</th><th>Stock</th><th>Price</th></tr>
        </thead>
        <tbody>
          <?php if (empty($lowStock)): ?>
          <tr><td colspan="3" style="text-align:center;color:var(--grey);padding:24px;">All good! No low stock items.</td></tr>
          <?php else: ?>
          <?php foreach ($lowStock as $p): ?>
          <tr>
            <td><?= htmlspecialchars($p['name']) ?></td>
            <td>
              <span style="color:<?= $p['stock']==0?'var(--red)':'#f39c12' ?>;">
                <?= $p['stock'] == 0 ? 'Out of stock' : $p['stock'].' left' ?>
              </span>
            </td>
            <td style="color:var(--gold);">$<?= number_format($p['price'],2) ?></td>
          </tr>
          <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

  </div>

</div>
