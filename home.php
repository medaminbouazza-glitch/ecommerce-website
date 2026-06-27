<?php
// ============================================================
//  pages/home.php
// ============================================================
$db = getDB();

// Filters / search
$search = trim($_GET['q'] ?? '');
$sort   = $_GET['sort'] ?? 'newest';

$params = [];
$where  = '';

if ($search !== '') {
    $where = "WHERE (p.name LIKE ? OR p.description LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$orderBy = match($sort) {
    'price_asc'  => 'p.price ASC',
    'price_desc' => 'p.price DESC',
    'name'       => 'p.name ASC',
    default      => 'p.id DESC',
};

$stmt = $db->prepare("SELECT * FROM products p $where ORDER BY $orderBy");
$stmt->execute($params);
$products = $stmt->fetchAll();
?>

<!-- Hero -->
<section class="hero">
  <div class="hero-label">New Collection 2025</div>
  <h1>Crafted for <em>Eternity</em></h1>
  <p>Discover handpicked luxury timepieces from the world's most prestigious ateliers.</p>
  <div class="hero-actions">
    <a href="#collection" class="btn btn-gold btn-lg">Explore Collection</a>
    <?php if (!isLoggedIn()): ?>
    <a href="index.php?page=signup" class="btn btn-outline btn-lg">Join Now</a>
    <?php endif; ?>
  </div>

  <!-- Animated stats bar -->
  <div style="display:flex;gap:60px;justify-content:center;margin-top:60px;flex-wrap:wrap;">
    <?php
    $total  = count($products);
    $minP   = $products ? min(array_column($products, 'price')) : 0;
    ?>
    <div style="text-align:center;">
      <div style="font-family:var(--font-display);font-size:2.5rem;color:var(--gold);" data-count="<?= $total ?>">0</div>
      <div style="font-size:10px;letter-spacing:.2em;text-transform:uppercase;color:var(--grey);margin-top:4px;">Timepieces</div>
    </div>
    <div style="text-align:center;">
      <div style="font-family:var(--font-display);font-size:2.5rem;color:var(--gold);" data-count="27">0</div>
      <div style="font-size:10px;letter-spacing:.2em;text-transform:uppercase;color:var(--grey);margin-top:4px;">Brands</div>
    </div>
    <div style="text-align:center;">
      <div style="font-family:var(--font-display);font-size:2.5rem;color:var(--gold);" data-count="4800">0</div>
      <div style="font-size:10px;letter-spacing:.2em;text-transform:uppercase;color:var(--grey);margin-top:4px;">Happy Clients</div>
    </div>
  </div>
</section>

<!-- Collection -->
<section id="collection" class="products-section">
  <div class="container">

    <!-- Toolbar -->
    <div style="display:flex;align-items:center;gap:16px;margin-bottom:32px;flex-wrap:wrap;">
      <form method="GET" style="display:flex;gap:8px;flex:1;min-width:240px;">
        <input type="hidden" name="page" value="home">
        <input type="text" name="q" value="<?= htmlspecialchars($search) ?>"
               class="form-control" placeholder="Search watches…" style="flex:1;">
        <button type="submit" class="btn btn-gold">Search</button>
        <?php if ($search): ?><a href="index.php" class="btn btn-ghost">Clear</a><?php endif; ?>
      </form>

      <form method="GET" style="display:flex;align-items:center;gap:8px;">
        <input type="hidden" name="page" value="home">
        <?php if ($search): ?><input type="hidden" name="q" value="<?= htmlspecialchars($search) ?>"><?php endif; ?>
        <label style="font-size:11px;letter-spacing:.1em;text-transform:uppercase;color:var(--grey);">Sort</label>
        <select name="sort" class="form-control" onchange="this.form.submit()" style="width:auto;">
          <option value="newest"     <?= $sort==='newest'    ?'selected':'' ?>>Newest</option>
          <option value="price_asc"  <?= $sort==='price_asc' ?'selected':'' ?>>Price ↑</option>
          <option value="price_desc" <?= $sort==='price_desc'?'selected':'' ?>>Price ↓</option>
          <option value="name"       <?= $sort==='name'      ?'selected':'' ?>>Name</option>
        </select>
      </form>
    </div>

    <div class="section-header">
      <h2 class="section-title">Our <span>Collection</span></h2>
      <span class="section-subtitle"><?= count($products) ?> timepiece<?= count($products)!==1?'s':'' ?></span>
    </div>

    <?php if (empty($products)): ?>
    <div class="empty-state">
      <div class="empty-state-icon">⌚</div>
      <h3>No watches found</h3>
      <p>Try a different search term.</p>
      <a href="index.php" class="btn btn-gold">View All</a>
    </div>
    <?php else: ?>

    <div class="products-grid">
      <?php foreach ($products as $i => $p): ?>
      <div class="product-card" style="animation-delay:<?= $i*0.07 ?>s;">

        <a href="index.php?page=product&id=<?= $p['id'] ?>">
          <div class="product-image-wrap">
            <?php if ($p['stock'] <= 3 && $p['stock'] > 0): ?>
              <span class="product-badge">Last <?= $p['stock'] ?></span>
            <?php elseif ($p['stock'] == 0): ?>
              <span class="product-badge" style="background:var(--grey2);">Sold Out</span>
            <?php endif; ?>
            <img src="<?= htmlspecialchars($p['image']) ?>"
                 alt="<?= htmlspecialchars($p['name']) ?>"
                 loading="lazy"
                 onerror="this.src='https://images.unsplash.com/photo-1523170335258-f5ed11844a49?w=600&q=80'">
          </div>
        </a>

        <div class="product-info">
          <a href="index.php?page=product&id=<?= $p['id'] ?>">
            <h3 class="product-name"><?= htmlspecialchars($p['name']) ?></h3>
          </a>
          <p class="product-desc"><?= htmlspecialchars($p['description']) ?></p>
          <div class="product-footer">
            <div>
              <div class="product-price"><sup>$</sup><?= number_format($p['price'], 2) ?></div>
              <div class="product-stock"><?= $p['stock'] > 0 ? "In Stock ({$p['stock']})" : 'Out of Stock' ?></div>
            </div>
            <?php if ($p['stock'] > 0): ?>
            <button class="add-to-cart-btn"
                    onclick="addToCart(<?= $p['id'] ?>, this)"
                    data-id="<?= $p['id'] ?>">
              Add to Cart
            </button>
            <?php else: ?>
            <button class="add-to-cart-btn" disabled style="opacity:.4;cursor:not-allowed;">Sold Out</button>
            <?php endif; ?>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>

  </div>
</section>
