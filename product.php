<?php
// ============================================================
//  pages/product.php
// ============================================================
$id = (int)($_GET['id'] ?? 0);
if (!$id) { header('Location: index.php'); exit; }

$db   = getDB();
$stmt = $db->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$p = $stmt->fetch();

if (!$p) { header('Location: index.php'); exit; }

// Related products
$rel = $db->prepare("SELECT * FROM products WHERE id != ? ORDER BY RAND() LIMIT 4");
$rel->execute([$id]);
$related = $rel->fetchAll();
?>

<div class="container">
  <div class="product-detail" data-reveal>

    <!-- Image -->
    <div class="product-detail-img">
      <img src="<?= htmlspecialchars($p['image']) ?>"
           alt="<?= htmlspecialchars($p['name']) ?>"
           onerror="this.src='https://images.unsplash.com/photo-1523170335258-f5ed11844a49?w=800&q=80'">
    </div>

    <!-- Info -->
    <div class="product-detail-info">
      <p class="product-detail-label">Luxury Timepiece</p>
      <h1 class="product-detail-name"><?= htmlspecialchars($p['name']) ?></h1>
      <div class="product-detail-price">$<?= number_format($p['price'], 2) ?></div>
      <p class="product-detail-desc"><?= htmlspecialchars($p['description']) ?></p>

      <div style="display:flex;gap:12px;align-items:center;margin-bottom:28px;flex-wrap:wrap;">
        <span style="font-size:11px;letter-spacing:.12em;text-transform:uppercase;color:<?= $p['stock']>0?'var(--green)':'var(--red)' ?>;">
          <?= $p['stock'] > 0 ? "✓ In Stock ({$p['stock']} available)" : "✗ Out of Stock" ?>
        </span>
      </div>

      <div style="display:flex;gap:12px;flex-wrap:wrap;">
        <?php if ($p['stock'] > 0): ?>
        <button class="btn btn-gold btn-lg" onclick="addToCart(<?= $p['id'] ?>, this)">
          Add to Cart
        </button>
        <?php endif; ?>
        <a href="index.php?page=cart" class="btn btn-outline btn-lg">View Cart</a>
      </div>

      <!-- Specs -->
      <div style="margin-top:40px;padding-top:24px;border-top:1px solid var(--border);">
        <div style="font-size:10px;letter-spacing:.2em;text-transform:uppercase;color:var(--gold);margin-bottom:16px;">Specifications</div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
          <?php
          $specs = [
            'SKU'          => 'CHR-' . str_pad($p['id'], 4, '0', STR_PAD_LEFT),
            'Category'     => 'Luxury Watch',
            'Stock'        => $p['stock'] . ' units',
            'Added'        => date('M Y', strtotime($p['created_at'])),
          ];
          foreach ($specs as $k => $v): ?>
          <div style="border:1px solid var(--border);padding:12px;border-radius:4px;">
            <div style="font-size:9px;letter-spacing:.15em;text-transform:uppercase;color:var(--grey);margin-bottom:4px;"><?= $k ?></div>
            <div style="font-size:13px;"><?= $v ?></div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>

  <!-- Related -->
  <?php if ($related): ?>
  <div class="divider"></div>
  <div class="products-section" style="padding-top:0;">
    <div class="section-header">
      <h2 class="section-title">You Might <span>Also Like</span></h2>
    </div>
    <div class="products-grid">
      <?php foreach ($related as $r): ?>
      <div class="product-card">
        <a href="index.php?page=product&id=<?= $r['id'] ?>">
          <div class="product-image-wrap" style="aspect-ratio:1;">
            <img src="<?= htmlspecialchars($r['image']) ?>" alt="<?= htmlspecialchars($r['name']) ?>"
                 onerror="this.src='https://images.unsplash.com/photo-1523170335258-f5ed11844a49?w=600&q=80'">
          </div>
        </a>
        <div class="product-info">
          <h3 class="product-name"><?= htmlspecialchars($r['name']) ?></h3>
          <div class="product-footer">
            <div class="product-price"><sup>$</sup><?= number_format($r['price'], 2) ?></div>
            <?php if ($r['stock'] > 0): ?>
            <button class="add-to-cart-btn" onclick="addToCart(<?= $r['id'] ?>, this)">Add</button>
            <?php endif; ?>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
  <?php endif; ?>
</div>
