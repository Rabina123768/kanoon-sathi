<?php
require_once __DIR__ . '/../includes/functions.php';
require_role('lawyer');
$page_title = 'Consultation Requests';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $consultationId = (int)($_POST['consultation_id'] ?? 0);
    $action = $_POST['action'] ?? '';
    $reply = trim($_POST['reply'] ?? '');

    // Make sure this consultation belongs to the logged-in lawyer
    $check = $pdo->prepare("SELECT id FROM consultations WHERE id = ? AND lawyer_id = ?");
    $check->execute([$consultationId, current_user_id()]);

    if ($check->fetch()) {
        if ($action === 'accept') {
            $stmt = $pdo->prepare("UPDATE consultations SET status = 'accepted', lawyer_reply = ? WHERE id = ?");
            $stmt->execute([clean($reply), $consultationId]);
            set_flash('success', 'Request accepted.');
        } elseif ($action === 'reject') {
            $stmt = $pdo->prepare("UPDATE consultations SET status = 'rejected', lawyer_reply = ? WHERE id = ?");
            $stmt->execute([clean($reply), $consultationId]);
            set_flash('success', 'Request declined.');
        } elseif ($action === 'complete') {
            $stmt = $pdo->prepare("UPDATE consultations SET status = 'completed' WHERE id = ?");
            $stmt->execute([$consultationId]);
            set_flash('success', 'Marked as completed.');
        }
    }
    redirect('/lawyer/consultations.php');
}

$stmt = $pdo->prepare("
    SELECT c.*, u.full_name AS client_name, u.phone AS client_phone
    FROM consultations c
    JOIN users u ON u.id = c.user_id
    WHERE c.lawyer_id = ?
    ORDER BY FIELD(c.status, 'pending','accepted','completed','rejected'), c.created_at DESC
");
$stmt->execute([current_user_id()]);
$rows = $stmt->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<div class="container dash-wrap">
  <aside class="dash-side">
    <a href="<?= BASE_URL ?>/lawyer/dashboard.php">Dashboard</a>
    <a href="<?= BASE_URL ?>/lawyer/consultations.php" class="active">Requests</a>
    <a href="<?= BASE_URL ?>/lawyer/profile.php">My Profile</a>
  </aside>

  <div class="dash-main">
    <h1>Consultation Requests</h1>

    <?php if ($rows): foreach ($rows as $row): ?>
      <div class="req-detail" style="margin-bottom:16px">
        <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px">
          <div>
            <h3 style="margin-bottom:4px"><?= clean($row['subject']) ?></h3>
            <div style="color:var(--ink-soft);font-size:14px">
              From <?= clean($row['client_name']) ?> &middot; <?= date('M d, Y', strtotime($row['created_at'])) ?>
              <?php if ($row['preferred_date']): ?> &middot; Preferred: <?= date('M d, Y', strtotime($row['preferred_date'])) ?><?php endif; ?>
            </div>
          </div>
          <span class="status-pill status-<?= $row['status'] ?>"><?= ucfirst($row['status']) ?></span>
        </div>
        <p style="margin-top:14px"><?= nl2br(clean($row['message'])) ?></p>

        <?php if ($row['status'] === 'pending'): ?>
          <form method="POST" style="margin-top:14px">
            <input type="hidden" name="consultation_id" value="<?= $row['id'] ?>">
            <div class="form-group">
              <label>Reply / Note (optional)</label>
              <textarea name="reply" placeholder="Add a note for the client..."></textarea>
            </div>
            <button type="submit" name="action" value="accept" class="btn btn-primary btn-sm">Accept</button>
            <button type="submit" name="action" value="reject" class="btn btn-outline btn-sm" style="color:var(--crimson);border-color:var(--crimson)">Decline</button>
          </form>
        <?php elseif ($row['status'] === 'accepted'): ?>
          <div style="margin-top:12px;padding:12px;background:var(--ivory);border-radius:8px">
            <strong>Client Contact:</strong> <?= clean($row['client_phone']) ?>
          </div>
          <form method="POST" style="margin-top:10px">
            <input type="hidden" name="consultation_id" value="<?= $row['id'] ?>">
            <button type="submit" name="action" value="complete" class="btn btn-gold btn-sm">Mark as Completed</button>
          </form>
        <?php endif; ?>
      </div>
    <?php endforeach; else: ?>
      <p style="color:var(--ink-soft)">No consultation requests yet.</p>
    <?php endif; ?>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
