<?php
// ============================================================
//  pages/orders.php
// ============================================================
requireLogin();

$db     = getDB();
$userId = $_SESSION['user_id'];

$success  = isset($_GET['success']) && $_GET['success'] == '1';
$orderId  = (int)($_GET['order_id'] ?? 0);

$stmt = $db->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY order_date DESC");
$stmt->execute([$userId]);
$orders = $stmt->fetchAll();
?>

<div class="container page-section">
  <h1 class="page-title">My <span>Orders</span></h1>

  <?php if ($success && $orderId): ?>
  <div class="alert alert-success" style="font-size:14px;padding:20px;margin-bottom:32px;">
    <strong>🎉 Order #<?= $orderId ?> placed successfully!</strong><br>
    Thank you for your purchase. We'll process your order shortly.
  </div>
  <?php endif; ?>

  <?php if (empty($orders)): ?>
  <div class="empty-state">
    <div class="empty-state-icon">📦</div>
    <h3>No orders yet</h3>
    <p>When you place an order, it will appear here.</p>
    <a href="index.php" class="btn btn-gold btn-lg">Start Shopping</a>
  </div>
  <?php else: ?>

  <div class="orders-list">
    <?php foreach ($orders as $i => $order):
      $itemStmt = $db->prepare("
          SELECT oi.quantity, oi.price, p.name, p.image
          FROM order_items oi
          JOIN products p ON p.id = oi.product_id
          WHERE oi.order_id = ?
      ");
      $itemStmt->execute([$order['id']]);
      $orderItems = $itemStmt->fetchAll();
    ?>
    <div class="order-card" style="animation-delay:<?= $i*0.07 ?>s;flex-direction:column;align-items:stretch;">
      <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;margin-bottom:16px;">
        <div>
          <div class="order-id">Order #<?= str_pad($order['id'], 6, '0', STR_PAD_LEFT) ?></div>
          <div class="order-date"><?= date('F j, Y — g:i A', strtotime($order['order_date'])) ?></div>
        </div>
        <div style="display:flex;align-items:center;gap:16px;">
          <span class="order-status status-<?= $order['status'] ?>"><?= ucfirst($order['status']) ?></span>
          <span class="order-total">$<?= number_format($order['total'], 2) ?></span>
        </div>
      </div>

      <!-- Items preview -->
      <div style="display:flex;gap:12px;flex-wrap:wrap;">
        <?php foreach ($orderItems as $oi): ?>
        <div style="display:flex;align-items:center;gap:10px;background:var(--dark3);border:1px solid var(--border);border-radius:6px;padding:10px 14px;min-width:200px;">
          <img src="<?= htmlspecialchars($oi['image']) ?>"
               style="width:40px;height:40px;object-fit:cover;border-radius:4px;"
               onerror="this.src='https://images.unsplash.com/photo-1523170335258-f5ed11844a49?w=80&q=80'">
          <div>
            <div style="font-size:13px;font-weight:400;"><?= htmlspecialchars($oi['name']) ?></div>
            <div style="font-size:11px;color:var(--grey);">Qty: <?= $oi['quantity'] ?> · $<?= number_format($oi['price'], 2) ?></div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
</div>
