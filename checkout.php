<?php
// ============================================================
//  pages/checkout.php
// ============================================================
requireLogin();

$db     = getDB();
$userId = $_SESSION['user_id'];

// Fetch cart
$stmt = $db->prepare("
    SELECT c.product_id, c.quantity, p.name, p.price, p.image, p.stock
    FROM cart c JOIN products p ON p.id = c.product_id
    WHERE c.user_id = ?
");
$stmt->execute([$userId]);
$items = $stmt->fetchAll();

if (empty($items)) {
    header('Location: index.php?page=cart');
    exit;
}

$subtotal = array_sum(array_map(fn($i) => $i['price'] * $i['quantity'], $items));
$shipping = $subtotal > 500 ? 0 : 25;
$total    = $subtotal + $shipping;

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstName = trim($_POST['first_name'] ?? '');
    $lastName  = trim($_POST['last_name']  ?? '');
    $email     = trim($_POST['email']      ?? '');
    $address   = trim($_POST['address']    ?? '');
    $city      = trim($_POST['city']       ?? '');
    $country   = trim($_POST['country']    ?? '');

    if (!$firstName || !$lastName || !$email || !$address || !$city || !$country) {
        $error = 'Please fill in all required fields.';
    } else {
        try {
            $db->beginTransaction();

            // Create order
            $orderStmt = $db->prepare("INSERT INTO orders (user_id, total, status) VALUES (?, ?, 'pending')");
            $orderStmt->execute([$userId, $total]);
            $orderId = $db->lastInsertId();

            // Insert order items & decrement stock
            $itemStmt  = $db->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
            $stockStmt = $db->prepare("UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?");

            foreach ($items as $item) {
                $itemStmt->execute([$orderId, $item['product_id'], $item['quantity'], $item['price']]);
                $stockStmt->execute([$item['quantity'], $item['product_id'], $item['quantity']]);
            }

            // Clear cart
            $db->prepare("DELETE FROM cart WHERE user_id = ?")->execute([$userId]);

            $db->commit();

            // Redirect to success
            header("Location: index.php?page=orders&success=1&order_id=$orderId");
            exit;

        } catch (Exception $e) {
            $db->rollBack();
            $error = 'Order failed. Please try again.';
        }
    }
}

// Prefill email
$userStmt = $db->prepare("SELECT email FROM users WHERE id = ?");
$userStmt->execute([$userId]);
$userData = $userStmt->fetch();
?>

<div class="container page-section">
  <h1 class="page-title">Check<span>out</span></h1>

  <?php if ($error): ?>
  <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <form method="POST" action="index.php?page=checkout">
    <div class="checkout-grid">

      <!-- Form -->
      <div>
        <div class="checkout-form-box">
          <h3>Shipping Information</h3>

          <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
            <div class="form-group">
              <label class="form-label">First Name *</label>
              <input type="text" name="first_name" class="form-control"
                     value="<?= htmlspecialchars($_POST['first_name'] ?? '') ?>" required>
            </div>
            <div class="form-group">
              <label class="form-label">Last Name *</label>
              <input type="text" name="last_name" class="form-control"
                     value="<?= htmlspecialchars($_POST['last_name'] ?? '') ?>" required>
            </div>
          </div>

          <div class="form-group">
            <label class="form-label">Email Address *</label>
            <input type="email" name="email" class="form-control"
                   value="<?= htmlspecialchars($_POST['email'] ?? $userData['email'] ?? '') ?>" required>
          </div>

          <div class="form-group">
            <label class="form-label">Phone</label>
            <input type="tel" name="phone" class="form-control"
                   value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>"
                   placeholder="Optional">
          </div>

          <div class="form-group">
            <label class="form-label">Street Address *</label>
            <input type="text" name="address" class="form-control"
                   value="<?= htmlspecialchars($_POST['address'] ?? '') ?>" required>
          </div>

          <div style="display:grid;grid-template-columns:2fr 1fr;gap:16px;">
            <div class="form-group">
              <label class="form-label">City *</label>
              <input type="text" name="city" class="form-control"
                     value="<?= htmlspecialchars($_POST['city'] ?? '') ?>" required>
            </div>
            <div class="form-group">
              <label class="form-label">ZIP Code</label>
              <input type="text" name="zip" class="form-control"
                     value="<?= htmlspecialchars($_POST['zip'] ?? '') ?>">
            </div>
          </div>

          <div class="form-group">
            <label class="form-label">Country *</label>
            <select name="country" class="form-control" required>
              <option value="">Select country…</option>
              <option>Tunisia</option>
              <option>France</option>
              <option>Germany</option>
              <option>United Kingdom</option>
              <option>United States</option>
              <option>Canada</option>
              <option>Australia</option>
              <option>Italy</option>
              <option>Spain</option>
              <option>Switzerland</option>
            </select>
          </div>

          <div class="form-group">
            <label class="form-label">Order Notes</label>
            <textarea name="notes" class="form-control" rows="3"
                      placeholder="Special instructions…"><?= htmlspecialchars($_POST['notes'] ?? '') ?></textarea>
          </div>
        </div>

        <!-- Payment notice -->
        <div class="checkout-form-box" style="margin-top:16px;">
          <h3>Payment</h3>
          <div style="border:1px dashed var(--gold);border-radius:6px;padding:20px;text-align:center;color:var(--grey);">
            <div style="font-size:30px;margin-bottom:8px;">💳</div>
            <div style="font-family:var(--font-display);font-size:1.1rem;color:var(--white);margin-bottom:4px;">Cash on Delivery</div>
            <div style="font-size:12px;">Payment accepted upon receipt of your order.</div>
          </div>
        </div>
      </div>

      <!-- Order Review -->
      <div class="order-review-box">
        <h3>Order Review</h3>

        <?php foreach ($items as $item): ?>
        <div class="order-review-item">
          <span><?= htmlspecialchars($item['name']) ?> × <?= $item['quantity'] ?></span>
          <span>$<?= number_format($item['price'] * $item['quantity'], 2) ?></span>
        </div>
        <?php endforeach; ?>

        <div class="summary-row" style="margin-top:12px;padding-top:12px;border-top:1px solid var(--border);">
          <span>Subtotal</span><span>$<?= number_format($subtotal, 2) ?></span>
        </div>
        <div class="summary-row">
          <span>Shipping</span>
          <span><?= $shipping > 0 ? '$'.number_format($shipping,2) : 'FREE' ?></span>
        </div>
        <div class="summary-row total" style="font-family:var(--font-display);font-size:1.4rem;color:var(--white);padding-top:12px;border-top:1px solid var(--border);margin-top:8px;">
          <span>Total</span>
          <span style="color:var(--gold);">$<?= number_format($total, 2) ?></span>
        </div>

        <button type="submit" class="btn btn-gold btn-full btn-lg" style="margin-top:20px;">
          Place Order
        </button>
        <a href="index.php?page=cart" class="btn btn-ghost btn-full" style="margin-top:8px;">
          Back to Cart
        </a>
      </div>

    </div>
  </form>
</div>
