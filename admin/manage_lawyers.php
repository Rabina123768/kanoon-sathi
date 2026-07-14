<?php
require_once __DIR__ . '/../includes/functions.php';
require_role('admin');
$page_title = 'Manage Lawyers';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $profileId = (int)($_POST['profile_id'] ?? 0);
    $action = $_POST['action'] ?? '';
    $reason = trim($_POST['reason'] ?? '');

    if ($action === 'approve') {
        $stmt = $pdo->prepare("UPDATE lawyer_profiles SET approval_status = 'approved', rejection_reason = NULL WHERE id = ?");
        $stmt->execute([$profileId]);
        set_flash('success', 'Lawyer approved.');
    } elseif ($action === 'reject') {
        $stmt = $pdo->prepare("UPDATE lawyer_profiles SET approval_status = 'rejected', rejection_reason = ? WHERE id = ?");
        $stmt->execute([clean($reason), $profileId]);
        set_flash('success', 'Lawyer application rejected.');
    }
    redirect('/admin/manage_lawyers.php');
}

$filter = $_GET['status'] ?? 'pending';
$sql = "SELECT l.*, u.full_name, u.email, u.phone, u.district FROM lawyer_profiles l
        JOIN users u ON u.id = l.user_id";
if (in_array($filter, ['pending', 'approved', 'rejected'], true)) {
    $sql .= " WHERE l.approval_status = " . $pdo->quote($filter);
}
$sql .= " ORDER BY l.created_at DESC";
$lawyers = $pdo->query($sql)->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<div class="container dash-wrap">
  <aside class="dash-side">
    <a href="<?= BASE_URL ?>/admin/dashboard.php">Dashboard</a>
    <a href="<?= BASE_URL ?>/admin/manage_lawyers.php" class="active">Lawyers</a>
    <a href="<?= BASE_URL ?>/admin/manage_users.php">Users</a>
    <a href="<?= BASE_URL ?>/admin/manage_documents.php">Documents</a>
  </aside>

  <div class="dash-main">
    <h1>Manage Lawyers</h1>

    <div class="filter-chips" style="justify-content:flex-start">
      <?php foreach (['pending','approved','rejected','all'] as $f): ?>
        <button type="button" class="<?= $filter === $f ? 'active' : '' ?>" onclick="location.href='?status=<?= $f ?>'"><?= ucfirst($f) ?></button>
      <?php endforeach; ?>
    </div>

    <?php foreach ($lawyers as $lw): ?>
      <div class="req-detail" style="margin-bottom:16px">
        <div style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:10px">
          <div>
            <h3 style="margin-bottom:4px"><?= clean($lw['full_name']) ?></h3>
            <div style="color:var(--ink-soft);font-size:14px"><?= clean($lw['email']) ?> &middot; <?= clean($lw['phone']) ?> &middot; <?= clean($lw['district'] ?: 'N/A') ?></div>
          </div>
          <span class="status-pill status-<?= $lw['approval_status'] ?>"><?= ucfirst($lw['approval_status']) ?></span>
        </div>

        <div class="req-meta">
          <div><strong>License No.</strong><span><?= clean($lw['license_number']) ?></span></div>
          <div><strong>Specialization</strong><span><?= clean($lw['specialization']) ?></span></div>
          <div><strong>Experience</strong><span><?= (int)$lw['experience_years'] ?> yrs</span></div>
          <div><strong>Fee</strong><span>NPR <?= number_format($lw['consultation_fee']) ?></span></div>
        </div>
        <p><?= clean($lw['bio']) ?: '<em>No bio provided.</em>' ?></p>

        <?php if ($lw['approval_status'] === 'pending'): ?>
          <form method="POST" style="margin-top:12px;display:flex;gap:10px;flex-wrap:wrap;align-items:center">
            <input type="hidden" name="profile_id" value="<?= $lw['id'] ?>">
            <input type="text" name="reason" placeholder="Reason (required to reject)" style="max-width:280px">
            <button type="submit" name="action" value="approve" class="btn btn-primary btn-sm">Approve</button>
            <button type="submit" name="action" value="reject" class="btn btn-outline btn-sm" style="color:var(--crimson);border-color:var(--crimson)">Reject</button>
          </form>
        <?php elseif ($lw['approval_status'] === 'rejected' && $lw['rejection_reason']): ?>
          <div style="margin-top:10px;padding:10px;background:#FBE9E9;border-radius:8px;font-size:14px">
            <strong>Reason:</strong> <?= clean($lw['rejection_reason']) ?>
          </div>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
    <?php if (!$lawyers): ?>
      <p style="color:var(--ink-soft)">No lawyers found for this filter.</p>
    <?php endif; ?>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
