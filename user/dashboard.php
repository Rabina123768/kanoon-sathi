<?php
require_once __DIR__ . '/../includes/functions.php';
require_role('user');
$page_title = 'My Dashboard';

$me = get_current_user_data($pdo);

$stmt = $pdo->prepare("SELECT COUNT(*) FROM consultations WHERE user_id = ?");
$stmt->execute([current_user_id()]);
$totalRequests = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM consultations WHERE user_id = ? AND status = 'pending'");
$stmt->execute([current_user_id()]);
$pendingRequests = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM consultations WHERE user_id = ? AND status = 'completed'");
$stmt->execute([current_user_id()]);
$completedRequests = $stmt->fetchColumn();

$recent = $pdo->prepare("
    SELECT c.*, u.full_name AS lawyer_name FROM consultations c
    JOIN users u ON u.id = c.lawyer_id
    WHERE c.user_id = ? ORDER BY c.created_at DESC LIMIT 5
");
$recent->execute([current_user_id()]);
$recentRows = $recent->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<div class="container dash-wrap">
  <aside class="dash-side">
    <a href="<?= BASE_URL ?>/user/dashboard.php" class="active">Dashboard</a>
    <a href="<?= BASE_URL ?>/user/search_documents.php">Document Guide</a>
    <a href="<?= BASE_URL ?>/user/book_consultation.php">Find a Lawyer</a>
    <a href="<?= BASE_URL ?>/user/my_consultations.php">My Requests</a>
  </aside>

  <div class="dash-main">
    <h1>Namaste, <?= clean($me['full_name']) ?> 👋</h1>
    <p style="color:var(--ink-soft)">Here's a quick look at your legal consultation activity.</p>

    <div class="stat-grid">
      <div class="stat-card"><strong><?= (int)$totalRequests ?></strong><span>Total Requests</span></div>
      <div class="stat-card"><strong><?= (int)$pendingRequests ?></strong><span>Pending</span></div>
      <div class="stat-card"><strong><?= (int)$completedRequests ?></strong><span>Completed</span></div>
      <div class="stat-card"><strong>7</strong><span>Document Guides</span></div>
    </div>

    <h3>Recent Consultation Requests</h3>
    <table>
      <tr><th>Lawyer</th><th>Subject</th><th>Status</th><th>Requested On</th></tr>
      <?php if ($recentRows): foreach ($recentRows as $row): ?>
        <tr>
          <td><?= clean($row['lawyer_name']) ?></td>
          <td><?= clean($row['subject']) ?></td>
          <td><span class="status-pill status-<?= $row['status'] ?>"><?= ucfirst($row['status']) ?></span></td>
          <td><?= date('M d, Y', strtotime($row['created_at'])) ?></td>
        </tr>
      <?php endforeach; else: ?>
        <tr><td colspan="4">You haven't made any consultation requests yet.</td></tr>
      <?php endif; ?>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
