<?php
// ============================================================
//  pages/cart.php
// ============================================================
requireLogin();

$db     = getDB();
$userId = $_SESSION['user_id'];

// Handle form actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action    = $_POST['action']     ?? '';
    $productId = (int)($_POST['product_id'] ?? 0);
    $quantity  = (int)($_POST['quantity']   ?? 1);

    if ($action === 'remove' && $productId) {
        $db->prepare("DELETE FROM cart WHERE user_id=? AND product_id=?")->execute([$userId, $productId]);
    } elseif ($action === 'update' && $productId && $quantity > 0) {
        $db->prepare("UPDATE cart SET quantity=? WHERE user_id=? AND product_id=?")->execute([$quantity, $userId, $productId]);
    }
    header('Location: index.php?page=cart');
    exit;
}

$stmt = $db->prepare("
    SELECT c.product_id, c.quantity, p.name, p.price, p.image, p.stock
    FROM cart c JOIN products p ON p.id = c.product_id
    WHERE c.user_id = ?
");
$stmt->execute([$userId]);
$items = $stmt->fetchAll();

$total = array_sum(array_map(fn($i) => $i['price'] * $i['quantity'], $items));
$shipping = $total > 500 ? 0 : 25;
?>

<div class="container page-section">
  <h1 class="page-title">Shopping <span>Cart</span></h1>

  <?php if (empty($items)): ?>
  <div class="empty-state">
    <div class="empty-state-icon">🛒</div>
    <h3>Your cart is empty</h3>
    <p>Browse our collection and add some timepieces.</p>
    <a href="index.php" class="btn btn-gold btn-lg">Explore Collection</a>
  </div>
  <?php else: ?>

  <div style="display:grid;grid-template-columns:1fr 340px;gap:32px;align-items:start;" class="cart-layout">

    <!-- Table -->
    <div class="cart-table-wrap">
      <table class="cart-table">
        <thead>
          <tr>
            <th colspan="2">Product</th>
            <th>Price</th>
            <th>Quantity</th>
            <th>Subtotal</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($items as $item): ?>
          <tr>
            <td style="width:90px;">
              <a href="index.php?page=product&id=<?= $item['product_id'] ?>">
                <img src="<?= htmlspecialchars($item['image']) ?>" class="cart-table-img"
                     alt="<?= htmlspecialchars($item['name']) ?>"
                     onerror="this.src='https://images.unsplash.com/photo-1523170335258-f5ed11844a49?w=200&q=80'">
              </a>
            </td>
            <td>
              <a href="index.php?page=product&id=<?= $item['product_id'] ?>"
                 style="font-family:var(--font-display);font-size:1.1rem;color:var(--white);">
                <?= htmlspecialchars($item['name']) ?>
              </a>
            </td>
            <td>$<?= number_format($item['price'], 2) ?></td>
            <td>
              <form method="POST" style="display:inline;">
                <input type="hidden" name="action"     value="update">
                <input type="hidden" name="product_id" value="<?= $item['product_id'] ?>">
                <div class="qty-control">
                  <button type="button" class="qty-btn"
                    onclick="this.nextElementSibling.stepDown();this.closest('form').submit()">−</button>
                  <input type="number" name="quantity" class="qty-input"
                         value="<?= $item['quantity'] ?>" min="1" max="<?= $item['stock'] ?>"
                         onchange="this.form.submit()">
                  <button type="button" class="qty-btn"
                    onclick="this.previousElementSibling.stepUp();this.closest('form').submit()">+</button>
                </div>
              </form>
            </td>
            <td style="font-family:var(--font-display);color:var(--gold);">
              $<?= number_format($item['price'] * $item['quantity'], 2) ?>
            </td>
            <td>
              <form method="POST" style="display:inline;">
                <input type="hidden" name="action"     value="remove">
                <input type="hidden" name="product_id" value="<?= $item['product_id'] ?>">
                <button type="submit" class="btn btn-ghost btn-sm"
                        onclick="return confirm('Remove this item?')">✕</button>
              </form>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>

      <div style="margin-top:20px;">
        <a href="index.php" class="btn btn-ghost">← Continue Shopping</a>
      </div>
    </div>

    <!-- Summary -->
    <div class="cart-summary-box" data-reveal>
      <div style="font-family:var(--font-display);font-size:1.3rem;margin-bottom:20px;padding-bottom:16px;border-bottom:1px solid var(--border);">
        Order Summary
      </div>
      <div class="summary-row">
        <span>Subtotal</span>
        <span>$<?= number_format($total, 2) ?></span>
      </div>
      <div class="summary-row">
        <span>Shipping</span>
        <span><?= $shipping > 0 ? '$'.number_format($shipping,2) : '<span style="color:var(--green)">FREE</span>' ?></span>
      </div>
      <?php if ($shipping > 0): ?>
      <div style="font-size:11px;color:var(--grey);margin-bottom:12px;">
        Free shipping on orders over $500
      </div>
      <?php endif; ?>
      <div class="summary-row total">
        <span>Total</span>
        <span>$<?= number_format($total + $shipping, 2) ?></span>
      </div>
      <a href="index.php?page=checkout" class="btn btn-gold btn-full btn-lg" style="margin-top:8px;">
        Proceed to Checkout
      </a>
    </div>

  </div>

  <style>
  @media(max-width:900px){
    .cart-layout{grid-template-columns:1fr!important;}
  }
  </style>
  <?php endif; ?>
</div>
