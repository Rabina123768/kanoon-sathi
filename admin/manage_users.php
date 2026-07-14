<?php
require_once __DIR__ . '/../includes/functions.php';
require_role('admin');
$page_title = 'Manage Users';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userId = (int)($_POST['user_id'] ?? 0);
    $status = $_POST['status'] ?? '';

    if (in_array($status, ['active', 'inactive', 'banned'], true) && $userId !== current_user_id()) {
        $stmt = $pdo->prepare("UPDATE users SET status = ? WHERE id = ? AND role != 'admin'");
        $stmt->execute([$status, $userId]);
        set_flash('success', 'User status updated.');
    }
    redirect('/admin/manage_users.php');
}

$roleFilter = $_GET['role'] ?? 'all';
$sql = "SELECT * FROM users WHERE role != 'admin'";
if (in_array($roleFilter, ['user', 'lawyer'], true)) {
    $sql .= " AND role = " . $pdo->quote($roleFilter);
}
$sql .= " ORDER BY created_at DESC";
$users = $pdo->query($sql)->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<div class="container dash-wrap">
  <aside class="dash-side">
    <a href="<?= BASE_URL ?>/admin/dashboard.php">Dashboard</a>
    <a href="<?= BASE_URL ?>/admin/manage_lawyers.php">Lawyers</a>
    <a href="<?= BASE_URL ?>/admin/manage_users.php" class="active">Users</a>
    <a href="<?= BASE_URL ?>/admin/manage_documents.php">Documents</a>
  </aside>

  <div class="dash-main">
    <h1>Manage Users</h1>

    <div class="filter-chips" style="justify-content:flex-start">
      <?php foreach (['all','user','lawyer'] as $f): ?>
        <button type="button" class="<?= $roleFilter === $f ? 'active' : '' ?>" onclick="location.href='?role=<?= $f ?>'"><?= ucfirst($f) ?>s</button>
      <?php endforeach; ?>
    </div>

    <table>
      <tr><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Joined</th><th>Action</th></tr>
      <?php foreach ($users as $u): ?>
        <tr>
          <td><?= clean($u['full_name']) ?></td>
          <td><?= clean($u['email']) ?></td>
          <td><?= ucfirst($u['role']) ?></td>
          <td><span class="status-pill status-<?= $u['status'] ?>"><?= ucfirst($u['status']) ?></span></td>
          <td><?= date('M d, Y', strtotime($u['created_at'])) ?></td>
          <td>
            <form method="POST" style="display:flex;gap:6px">
              <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
              <select name="status" onchange="this.form.submit()">
                <option value="active" <?= $u['status'] === 'active' ? 'selected' : '' ?>>Active</option>
                <option value="inactive" <?= $u['status'] === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                <option value="banned" <?= $u['status'] === 'banned' ? 'selected' : '' ?>>Banned</option>
              </select>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
