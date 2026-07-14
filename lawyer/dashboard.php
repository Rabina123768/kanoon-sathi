<?php
require_once __DIR__ . '/../includes/functions.php';
require_role('lawyer');
$page_title = 'Lawyer Dashboard';

$me = get_current_user_data($pdo);

$stmt = $pdo->prepare("SELECT * FROM lawyer_profiles WHERE user_id = ?");
$stmt->execute([current_user_id()]);
$profile = $stmt->fetch();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM consultations WHERE lawyer_id = ?");
$stmt->execute([current_user_id()]);
$total = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM consultations WHERE lawyer_id = ? AND status = 'pending'");
$stmt->execute([current_user_id()]);
$pending = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM consultations WHERE lawyer_id = ? AND status = 'accepted'");
$stmt->execute([current_user_id()]);
$accepted = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM consultations WHERE lawyer_id = ? AND status = 'completed'");
$stmt->execute([current_user_id()]);
$completed = $stmt->fetchColumn();

require_once __DIR__ . '/../includes/header.php';
?>

<div class="container dash-wrap">
  <aside class="dash-side">
    <a href="<?= BASE_URL ?>/lawyer/dashboard.php" class="active">Dashboard</a>
    <a href="<?= BASE_URL ?>/lawyer/consultations.php">Requests</a>
    <a href="<?= BASE_URL ?>/lawyer/profile.php">My Profile</a>
  </aside>

  <div class="dash-main">
    <h1>Namaste, Adv. <?= clean($me['full_name']) ?></h1>

    <?php if ($profile['approval_status'] === 'pending'): ?>
      <div class="flash flash-error">Your profile is still pending admin approval. You won't receive requests until approved.</div>
    <?php elseif ($profile['approval_status'] === 'approved'): ?>
      <div class="flash flash-success">Your profile is verified and visible to clients.</div>
    <?php endif; ?>

    <div class="stat-grid">
      <div class="stat-card"><strong><?= (int)$total ?></strong><span>Total Requests</span></div>
      <div class="stat-card"><strong><?= (int)$pending ?></strong><span>Pending</span></div>
      <div class="stat-card"><strong><?= (int)$accepted ?></strong><span>Accepted</span></div>
      <div class="stat-card"><strong><?= (int)$completed ?></strong><span>Completed</span></div>
    </div>

    <h3>Quick Info</h3>
    <table>
      <tr><th>Specialization</th><td><?= clean($profile['specialization']) ?></td></tr>
      <tr><th>Experience</th><td><?= (int)$profile['experience_years'] ?> years</td></tr>
      <tr><th>Consultation Fee</th><td>NPR <?= number_format($profile['consultation_fee']) ?></td></tr>
      <tr><th>License Number</th><td><?= clean($profile['license_number']) ?></td></tr>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
