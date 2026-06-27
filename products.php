<?php
// ============================================================
//  admin/pages/products.php
// ============================================================
$db = getDB();
$search = trim($_GET['q'] ?? '');
$params = [];
$where  = '';

if ($search) {
    $where = "WHERE name LIKE ? OR description LIKE ?";
    $params = ["%$search%", "%$search%"];
}

$products = $db->prepare("SELECT * FROM products $where ORDER BY id DESC");
$products->execute($params);
$products = $products->fetchAll();

$msg = $_GET['msg'] ?? '';
?>

<div class="admin-topbar">
  <h1>Products</h1>
  <a href="index.php?page=product_add" class="btn btn-gold btn-sm">+ Add Product</a>
</div>

<div class="admin-content">

  <?php if ($msg === 'added'):   echo '<div class="alert alert-success">Product added successfully!</div>'; endif; ?>
  <?php if ($msg === 'updated'): echo '<div class="alert alert-success">Product updated successfully!</div>'; endif; ?>
  <?php if ($msg === 'deleted'): echo '<div class="alert alert-error">Product deleted.</div>'; endif; ?>

  <!-- Search -->
  <form method="GET" style="display:flex;gap:8px;margin-bottom:24px;max-width:400px;">
    <input type="hidden" name="page" value="products">
    <input type="text" name="q" class="form-control" value="<?= htmlspecialchars($search) ?>" placeholder="Search products…">
    <button type="submit" class="btn btn-gold btn-sm">Search</button>
    <?php if ($search): ?><a href="index.php?page=products" class="btn btn-ghost btn-sm">Clear</a><?php endif; ?>
  </form>

  <table class="admin-table">
    <thead>
      <tr>
        <th>ID</th>
        <th>Image</th>
        <th>Name</th>
        <th>Price</th>
        <th>Stock</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php if (empty($products)): ?>
      <tr><td colspan="6" style="text-align:center;color:var(--grey);padding:32px;">No products found.</td></tr>
      <?php else: ?>
      <?php foreach ($products as $p): ?>
      <tr>
        <td style="color:var(--grey);">#<?= $p['id'] ?></td>
        <td>
          <img src="<?= htmlspecialchars($p['image']) ?>" style="width:52px;height:52px;object-fit:cover;border-radius:4px;border:1px solid var(--border);"
               onerror="this.src='https://images.unsplash.com/photo-1523170335258-f5ed11844a49?w=100&q=80'">
        </td>
        <td>
          <div style="font-weight:400;"><?= htmlspecialchars($p['name']) ?></div>
          <div style="font-size:11px;color:var(--grey);margin-top:2px;"><?= mb_strimwidth(htmlspecialchars($p['description']), 0, 60, '…') ?></div>
        </td>
        <td style="color:var(--gold);">$<?= number_format($p['price'],2) ?></td>
        <td>
          <span style="color:<?= $p['stock']==0?'var(--red)':($p['stock']<=3?'#f39c12':'var(--green)') ?>;">
            <?= $p['stock'] ?>
          </span>
        </td>
        <td>
          <div style="display:flex;gap:8px;">
            <a href="index.php?page=product_edit&id=<?= $p['id'] ?>" class="btn btn-ghost btn-sm">Edit</a>
            <a href="index.php?page=product_delete&id=<?= $p['id'] ?>"
               class="btn btn-danger btn-sm"
               onclick="return confirm('Delete <?= addslashes($p['name']) ?>? This cannot be undone.')">Delete</a>
          </div>
        </td>
      </tr>
      <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>

</div>
