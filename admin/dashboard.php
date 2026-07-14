<?php
require_once __DIR__ . '/../includes/functions.php';
require_role('admin');
$page_title = 'Admin Dashboard';

$totalUsers = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'user'")->fetchColumn();
$totalLawyers = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'lawyer'")->fetchColumn();
$pendingLawyers = $pdo->query("SELECT COUNT(*) FROM lawyer_profiles WHERE approval_status = 'pending'")->fetchColumn();
$totalConsultations = $pdo->query("SELECT COUNT(*) FROM consultations")->fetchColumn();
$totalDocs = $pdo->query("SELECT COUNT(*) FROM document_requirements")->fetchColumn();

$recentLawyers = $pdo->query("
    SELECT u.full_name, u.email, l.specialization, l.approval_status, l.created_at
    FROM lawyer_profiles l JOIN users u ON u.id = l.user_id
    ORDER BY l.created_at DESC LIMIT 5
")->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<div class="container dash-wrap">
  <aside class="dash-side">
    <a href="<?= BASE_URL ?>/admin/dashboard.php" class="active">Dashboard</a>
    <a href="<?= BASE_URL ?>/admin/manage_lawyers.php">Lawyers</a>
    <a href="<?= BASE_URL ?>/admin/manage_users.php">Users</a>
    <a href="<?= BASE_URL ?>/admin/manage_documents.php">Documents</a>
  </aside>

  <div class="dash-main">
    <h1>Admin Overview</h1>

    <?php if ($pendingLawyers > 0): ?>
      <div class="flash flash-error">
        You have <?= (int)$pendingLawyers ?> lawyer application(s) awaiting review.
        <a href="<?= BASE_URL ?>/admin/manage_lawyers.php" style="font-weight:700">Review now &rarr;</a>
      </div>
    <?php endif; ?>

    <div class="stat-grid">
      <div class="stat-card"><strong><?= (int)$totalUsers ?></strong><span>Registered Users</span></div>
      <div class="stat-card"><strong><?= (int)$totalLawyers ?></strong><span>Total Lawyers</span></div>
      <div class="stat-card"><strong><?= (int)$totalConsultations ?></strong><span>Consultations</span></div>
      <div class="stat-card"><strong><?= (int)$totalDocs ?></strong><span>Document Guides</span></div>
    </div>

    <h3>Recent Lawyer Applications</h3>
    <table>
      <tr><th>Name</th><th>Email</th><th>Specialization</th><th>Status</th><th>Applied On</th></tr>
      <?php foreach ($recentLawyers as $lw): ?>
        <tr>
          <td><?= clean($lw['full_name']) ?></td>
          <td><?= clean($lw['email']) ?></td>
          <td><?= clean($lw['specialization']) ?></td>
          <td><span class="status-pill status-<?= $lw['approval_status'] ?>"><?= ucfirst($lw['approval_status']) ?></span></td>
          <td><?= date('M d, Y', strtotime($lw['created_at'])) ?></td>
        </tr>
      <?php endforeach; ?>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
