<?php
require_once __DIR__ . '/../includes/functions.php';
require_role('admin');
$page_title = 'Manage Documents';

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM document_requirements WHERE id = ?");
    $stmt->execute([$id]);
    set_flash('success', 'Document guide deleted.');
    redirect('/admin/manage_documents.php');
}

$docs = $pdo->query("
    SELECT r.*, c.name AS category_name FROM document_requirements r
    JOIN document_categories c ON c.id = r.category_id
    ORDER BY r.created_at DESC
")->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<div class="container dash-wrap">
  <aside class="dash-side">
    <a href="<?= BASE_URL ?>/admin/dashboard.php">Dashboard</a>
    <a href="<?= BASE_URL ?>/admin/manage_lawyers.php">Lawyers</a>
    <a href="<?= BASE_URL ?>/admin/manage_users.php">Users</a>
    <a href="<?= BASE_URL ?>/admin/manage_documents.php" class="active">Documents</a>
  </aside>

  <div class="dash-main">
    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px">
      <h1>Document Requirement Guides</h1>
      <a href="<?= BASE_URL ?>/admin/document_form.php" class="btn btn-primary">+ Add New Guide</a>
    </div>

    <table>
      <tr><th>Title</th><th>Category</th><th>Office</th><th>Added</th><th>Actions</th></tr>
      <?php foreach ($docs as $d): ?>
        <tr>
          <td><?= clean($d['title']) ?></td>
          <td><?= clean($d['category_name']) ?></td>
          <td><?= clean($d['responsible_office'] ?: 'N/A') ?></td>
          <td><?= date('M d, Y', strtotime($d['created_at'])) ?></td>
          <td>
            <a href="<?= BASE_URL ?>/admin/document_form.php?id=<?= $d['id'] ?>" class="btn btn-outline btn-sm" style="color:var(--navy);border-color:var(--border)">Edit</a>
            <a href="?delete=<?= $d['id'] ?>" class="btn btn-outline btn-sm" style="color:var(--crimson);border-color:var(--crimson)" onclick="return confirm('Delete this guide?')">Delete</a>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$docs): ?>
        <tr><td colspan="5">No document guides yet.</td></tr>
      <?php endif; ?>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
