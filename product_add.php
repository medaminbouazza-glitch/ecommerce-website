<?php
// ============================================================
//  admin/pages/product_add.php
// ============================================================
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = trim($_POST['name']        ?? '');
    $description = trim($_POST['description'] ?? '');
    $price       = (float)($_POST['price']    ?? 0);
    $stock       = (int)($_POST['stock']      ?? 0);
    $imageUrl    = trim($_POST['image_url']   ?? '');

    if (!$name || $price <= 0) {
        $error = 'Name and a valid price are required.';
    } else {
        $db = getDB();

        // Handle file upload
        $imagePath = $imageUrl ?: 'https://images.unsplash.com/photo-1523170335258-f5ed11844a49?w=600&q=80';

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

        $stmt = $db->prepare("INSERT INTO products (name, description, price, image, stock) VALUES (?,?,?,?,?)");
        $stmt->execute([$name, $description, $price, $imagePath, $stock]);

        header('Location: index.php?page=products&msg=added');
        exit;
    }
}
?>

<div class="admin-topbar">
  <h1>Add Product</h1>
  <a href="index.php?page=products" class="btn btn-ghost btn-sm">← Back</a>
</div>

<div class="admin-content">
  <div class="admin-form-box">
    <h2>New Timepiece</h2>

    <?php if ($error): ?>
    <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
      <div class="form-group">
        <label class="form-label">Product Name *</label>
        <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
      </div>

      <div class="form-group">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control" rows="4"><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
      </div>

      <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
        <div class="form-group">
          <label class="form-label">Price (USD) *</label>
          <input type="number" name="price" class="form-control" step="0.01" min="0"
                 value="<?= htmlspecialchars($_POST['price'] ?? '') ?>" required>
        </div>
        <div class="form-group">
          <label class="form-label">Stock Quantity *</label>
          <input type="number" name="stock" class="form-control" min="0"
                 value="<?= htmlspecialchars($_POST['stock'] ?? '0') ?>" required>
        </div>
      </div>

      <div class="form-group">
        <label class="form-label">Upload Image</label>
        <input type="file" name="image" class="form-control" accept="image/*"
               onchange="previewImg(this)">
        <img id="img-preview" class="admin-img-preview" style="display:none;" alt="Preview">
      </div>

      <div class="form-group">
        <label class="form-label">— or — Image URL</label>
        <input type="url" name="image_url" class="form-control"
               placeholder="https://…"
               value="<?= htmlspecialchars($_POST['image_url'] ?? '') ?>">
        <div class="form-hint">Leave blank if uploading a file above.</div>
      </div>

      <div style="display:flex;gap:10px;margin-top:8px;">
        <button type="submit" class="btn btn-gold">Add Product</button>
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
    reader.onload = e => {
      preview.src = e.target.result;
      preview.style.display = 'block';
    };
    reader.readAsDataURL(input.files[0]);
  }
}
</script>
