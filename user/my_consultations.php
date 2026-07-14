<?php
require_once __DIR__ . '/../includes/functions.php';
require_role('user');
$page_title = 'My Requests';

$stmt = $pdo->prepare("
    SELECT c.*, u.full_name AS lawyer_name, u.phone AS lawyer_phone
    FROM consultations c
    JOIN users u ON u.id = c.lawyer_id
    WHERE c.user_id = ?
    ORDER BY c.created_at DESC
");
$stmt->execute([current_user_id()]);
$rows = $stmt->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<div class="container dash-wrap">
  <aside class="dash-side">
    <a href="<?= BASE_URL ?>/user/dashboard.php">Dashboard</a>
    <a href="<?= BASE_URL ?>/user/search_documents.php">Document Guide</a>
    <a href="<?= BASE_URL ?>/user/book_consultation.php">Find a Lawyer</a>
    <a href="<?= BASE_URL ?>/user/my_consultations.php" class="active">My Requests</a>
  </aside>

  <div class="dash-main">
    <h1>My Consultation Requests</h1>

    <?php if ($rows): foreach ($rows as $row): ?>
      <div class="req-detail" style="margin-bottom:16px">
        <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px">
          <div>
            <h3 style="margin-bottom:4px"><?= clean($row['subject']) ?></h3>
            <div style="color:var(--ink-soft);font-size:14px">
              With <?= clean($row['lawyer_name']) ?> &middot; Requested <?= date('M d, Y', strtotime($row['created_at'])) ?>
            </div>
          </div>
          <span class="status-pill status-<?= $row['status'] ?>"><?= ucfirst($row['status']) ?></span>
        </div>
        <p style="margin-top:14px"><?= nl2br(clean($row['message'])) ?></p>
        <?php if ($row['status'] === 'accepted'): ?>
          <div style="margin-top:12px;padding:12px;background:var(--ivory);border-radius:8px">
            <strong>Contact:</strong> <?= clean($row['lawyer_phone']) ?>
          </div>
        <?php endif; ?>
        <?php if ($row['lawyer_reply']): ?>
          <div style="margin-top:12px;padding:12px;background:#EAF2ED;border-radius:8px">
            <strong>Lawyer's Reply:</strong> <?= nl2br(clean($row['lawyer_reply'])) ?>
          </div>
        <?php endif; ?>
      </div>
    <?php endforeach; else: ?>
      <p style="color:var(--ink-soft)">You haven't sent any consultation requests yet.
      <a href="<?= BASE_URL ?>/user/book_consultation.php">Find a lawyer &rarr;</a></p>
    <?php endif; ?>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
