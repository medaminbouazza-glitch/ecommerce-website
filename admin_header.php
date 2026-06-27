<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CHRONOS Admin – <?= ucfirst($page) ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;600&family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/style.css">
<style>
/* ── Admin Layout ──────────────────────────────────────────── */
body { display: flex; min-height: 100vh; padding-top: 0; }

.admin-sidebar {
  width: 240px;
  min-height: 100vh;
  background: var(--dark);
  border-right: 1px solid var(--border);
  display: flex;
  flex-direction: column;
  position: fixed;
  top: 0; left: 0;
  z-index: 100;
}

.admin-logo {
  padding: 28px 24px;
  border-bottom: 1px solid var(--border);
  font-family: var(--font-display);
  font-size: 1.6rem;
  font-weight: 600;
  color: var(--gold);
  letter-spacing: 0.2em;
}

.admin-logo span {
  display: block;
  font-size: 9px;
  letter-spacing: 0.2em;
  text-transform: uppercase;
  color: var(--grey);
  margin-top: 2px;
  font-family: var(--font-body);
  font-weight: 400;
}

.admin-nav { padding: 16px 0; flex: 1; }

.admin-nav-section {
  font-size: 9px;
  letter-spacing: 0.2em;
  text-transform: uppercase;
  color: var(--grey2);
  padding: 12px 24px 6px;
}

.admin-nav a {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 11px 24px;
  font-size: 13px;
  color: var(--grey);
  transition: all var(--transition);
  border-left: 2px solid transparent;
}

.admin-nav a:hover {
  color: var(--white);
  background: rgba(255,255,255,.04);
  border-left-color: var(--gold);
}

.admin-nav a.active {
  color: var(--gold);
  background: rgba(201,168,76,.06);
  border-left-color: var(--gold);
}

.admin-nav-icon { font-size: 15px; width: 18px; text-align: center; }

.admin-user-bar {
  padding: 16px 20px;
  border-top: 1px solid var(--border);
  display: flex;
  align-items: center;
  gap: 10px;
}

.admin-avatar {
  width: 34px; height: 34px;
  background: var(--gold);
  color: var(--black);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 13px;
  font-weight: 600;
}

.admin-main {
  margin-left: 240px;
  flex: 1;
  min-height: 100vh;
  background: var(--black);
}

.admin-topbar {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 20px 36px;
  border-bottom: 1px solid var(--border);
  background: var(--dark);
  position: sticky;
  top: 0;
  z-index: 50;
}

.admin-topbar h1 {
  font-family: var(--font-display);
  font-size: 1.8rem;
  font-weight: 300;
}

.admin-content {
  padding: 36px;
}

/* Admin table */
.admin-table {
  width: 100%;
  border-collapse: collapse;
  background: var(--dark2);
  border: 1px solid var(--border);
  border-radius: var(--radius-lg);
  overflow: hidden;
}

.admin-table thead { background: var(--dark3); }

.admin-table th {
  font-size: 9px;
  letter-spacing: 0.2em;
  text-transform: uppercase;
  color: var(--grey);
  padding: 14px 16px;
  text-align: left;
}

.admin-table td {
  padding: 14px 16px;
  border-top: 1px solid var(--border);
  font-size: 13px;
  vertical-align: middle;
}

.admin-table tr:hover td { background: rgba(255,255,255,.02); }

/* Stat cards */
.admin-stats {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 20px;
  margin-bottom: 36px;
}

.stat-card {
  background: var(--dark2);
  border: 1px solid var(--border);
  border-radius: var(--radius-lg);
  padding: 24px;
  transition: border-color var(--transition);
  animation: fadeInUp 0.4s ease both;
}

.stat-card:hover { border-color: rgba(201,168,76,.4); }

.stat-label {
  font-size: 10px;
  letter-spacing: 0.2em;
  text-transform: uppercase;
  color: var(--grey);
  margin-bottom: 10px;
}

.stat-value {
  font-family: var(--font-display);
  font-size: 2.5rem;
  color: var(--gold);
  font-weight: 600;
}

.stat-sub {
  font-size: 11px;
  color: var(--grey2);
  margin-top: 4px;
}

/* Admin form */
.admin-form-box {
  background: var(--dark2);
  border: 1px solid var(--border);
  border-radius: var(--radius-lg);
  padding: 36px;
  max-width: 700px;
}

.admin-form-box h2 {
  font-family: var(--font-display);
  font-size: 1.8rem;
  font-weight: 300;
  margin-bottom: 28px;
  padding-bottom: 16px;
  border-bottom: 1px solid var(--border);
}

.admin-img-preview {
  width: 120px;
  height: 120px;
  object-fit: cover;
  border-radius: var(--radius);
  border: 1px solid var(--border);
  margin-top: 10px;
}

@media(max-width:900px){
  .admin-sidebar { display:none; }
  .admin-main { margin-left: 0; }
}
</style>
</head>
<body>

<!-- Sidebar -->
<aside class="admin-sidebar">
  <div class="admin-logo">
    CHRONOS<span>Admin Panel</span>
  </div>

  <nav class="admin-nav">
    <div class="admin-nav-section">Overview</div>
    <a href="index.php?page=dashboard" class="<?= $page==='dashboard'?'active':'' ?>">
      <span class="admin-nav-icon">📊</span> Dashboard
    </a>

    <div class="admin-nav-section">Catalog</div>
    <a href="index.php?page=products" class="<?= in_array($page,['products','product_add','product_edit'])?'active':'' ?>">
      <span class="admin-nav-icon">⌚</span> Products
    </a>

    <div class="admin-nav-section">Commerce</div>
    <a href="index.php?page=orders" class="<?= $page==='orders'?'active':'' ?>">
      <span class="admin-nav-icon">📦</span> Orders
    </a>
    <a href="index.php?page=users" class="<?= $page==='users'?'active':'' ?>">
      <span class="admin-nav-icon">👥</span> Users
    </a>

    <div class="admin-nav-section">System</div>
    <a href="../index.php" target="_blank">
      <span class="admin-nav-icon">🌐</span> View Store
    </a>
    <a href="index.php?page=logout">
      <span class="admin-nav-icon">🚪</span> Logout
    </a>
  </nav>

  <div class="admin-user-bar">
    <div class="admin-avatar"><?= strtoupper(substr($_SESSION['name'] ?? 'A', 0, 1)) ?></div>
    <div>
      <div style="font-size:13px;"><?= htmlspecialchars($_SESSION['name'] ?? 'Admin') ?></div>
      <div style="font-size:10px;color:var(--gold);letter-spacing:.08em;">Administrator</div>
    </div>
  </div>
</aside>

<!-- Main content area -->
<div class="admin-main">
<div id="admin-toast" style="position:fixed;bottom:24px;right:24px;background:var(--dark2);border:1px solid var(--border);padding:14px 24px;border-radius:8px;font-size:13px;z-index:9999;display:none;animation:fadeInUp .3s ease;"></div>
