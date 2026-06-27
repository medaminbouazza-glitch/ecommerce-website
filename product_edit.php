<?php
// ============================================================
//  admin/pages/product_edit.php
// ============================================================
$id = (int)($_GET['id'] ?? 0);
if (!$id) { header('Location: index.php?page=products'); exit; }

$db = getDB();
$stmt = $db->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) { header('Location: index.php?page=products'); exit; }

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = trim($_POST['name']        ?? '');
    $description = trim($_POST['description'] ?? '');
    $price       = (float)($_POST['price']    ?? 0);
    $stock       = (int)($_POST['stock']      ?? 0);
    $imageUrl    = trim($_POST['image_url']   ?? $product['image']);

    if (!$name || $price <= 0) {
        $error = 'Name and a valid price are required.';
    } else {
        $imagePath = $imageUrl ?: $product['image'];

        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg','jpeg','png','webp','gif'])) {
                $filename = 'prod_' . time() . '_' . mt_rand(100,999) . '.' . $ext;
                $dest     = UPLOAD_DIR . $filename;
                if (move_uploaded_file($_FILES['image']['tmp_name'], $dest)) {
                    $imagePath = UPLOAD_URL . $filename;
                }
            }
        }

        $upd = $db->prepare("UPDATE products SET name=?, description=?, price=?, image=?, stock=? WHERE id=?");
        $upd->execute([$name, $description, $price, $imagePath, $stock, $id]);

        header('Location: index.php?page=products&msg=updated');
        exit;
    }
}
?>

<div class="admin-topbar">
  <h1>Edit Product</h1>
  <a href="index.php?page=products" class="btn btn-ghost btn-sm">← Back</a>
</div>

<div class="admin-content">
  <div class="admin-form-box">
    <h2><?= htmlspecialchars($product['name']) ?></h2>

    <?php if ($error): ?>
    <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
      <div class="form-group">
        <label class="form-label">Product Name *</label>
        <input type="text" name="name" class="form-control"
               value="<?= htmlspecialchars($_POST['name'] ?? $product['name']) ?>" required>
      </div>

      <div class="form-group">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control" rows="4"><?= htmlspecialchars($_POST['description'] ?? $product['description']) ?></textarea>
      </div>

      <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
        <div class="form-group">
          <label class="form-label">Price (USD) *</label>
          <input type="number" name="price" class="form-control" step="0.01" min="0"
                 value="<?= htmlspecialchars($_POST['price'] ?? $product['price']) ?>" required>
        </div>
        <div class="form-group">
          <label class="form-label">Stock Quantity</label>
          <input type="number" name="stock" class="form-control" min="0"
                 value="<?= htmlspecialchars($_POST['stock'] ?? $product['stock']) ?>">
        </div>
      </div>

      <!-- Current image -->
      <div class="form-group">
        <label class="form-label">Current Image</label>
        <img src="<?= htmlspecialchars($product['image']) ?>" class="admin-img-preview" id="img-preview"
             onerror="this.src='https://images.unsplash.com/photo-1523170335258-f5ed11844a49?w=200&q=80'">
      </div>

      <div class="form-group">
        <label class="form-label">Replace Image (Upload)</label>
        <input type="file" name="image" class="form-control" accept="image/*"
               onchange="previewImg(this)">
      </div>

      <div class="form-group">
        <label class="form-label">— or — Image URL</label>
        <input type="url" name="image_url" class="form-control"
               value="<?= htmlspecialchars($_POST['image_url'] ?? $product['image']) ?>"
               placeholder="https://…">
      </div>

      <div style="display:flex;gap:10px;margin-top:8px;">
        <button type="submit" class="btn btn-gold">Save Changes</button>
        <a href="index.php?page=products" class="btn btn-ghost">Cancel</a>
      </div>
    </form>
  </div>
</div>

<script>
function previewImg(input) {
  const preview = document.getElementById('img-preview');
  if (input.files && input.files[0]) {
    const reader = new FileReader();
    reader.onload = e => { preview.src = e.target.result; };
    reader.readAsDataURL(input.files[0]);
  }
}
</script>
