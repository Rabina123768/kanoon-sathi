<?php
require_once __DIR__ . '/../includes/functions.php';
require_role('lawyer');
$page_title = 'My Profile';

$me = get_current_user_data($pdo);
$stmt = $pdo->prepare("SELECT * FROM lawyer_profiles WHERE user_id = ?");
$stmt->execute([current_user_id()]);
$profile = $stmt->fetch();

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $phone = trim($_POST['phone'] ?? '');
    $district = trim($_POST['district'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $specialization = trim($_POST['specialization'] ?? '');
    $experience = (int)($_POST['experience_years'] ?? 0);
    $fee = trim($_POST['consultation_fee'] ?? '');
    $bio = trim($_POST['bio'] ?? '');

    if ($phone === '') $errors[] = 'Phone is required.';
    if ($specialization === '') $errors[] = 'Specialization is required.';
    if (!is_numeric($fee)) $errors[] = 'Consultation fee must be a number.';

    if (!$errors) {
        $stmt = $pdo->prepare("UPDATE users SET phone = ?, district = ?, address = ? WHERE id = ?");
        $stmt->execute([clean($phone), clean($district), clean($address), current_user_id()]);

        $stmt = $pdo->prepare("UPDATE lawyer_profiles SET specialization = ?, experience_years = ?, consultation_fee = ?, bio = ? WHERE user_id = ?");
        $stmt->execute([clean($specialization), $experience, (float)$fee, clean($bio), current_user_id()]);

        set_flash('success', 'Profile updated successfully.');
        redirect('/lawyer/profile.php');
    }

    $me = array_merge($me, ['phone' => $phone, 'district' => $district, 'address' => $address]);
    $profile = array_merge($profile, ['specialization' => $specialization, 'experience_years' => $experience, 'consultation_fee' => $fee, 'bio' => $bio]);
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="container dash-wrap">
  <aside class="dash-side">
    <a href="<?= BASE_URL ?>/lawyer/dashboard.php">Dashboard</a>
    <a href="<?= BASE_URL ?>/lawyer/consultations.php">Requests</a>
    <a href="<?= BASE_URL ?>/lawyer/profile.php" class="active">My Profile</a>
  </aside>

  <div class="dash-main">
    <h1>My Profile</h1>
    <span class="status-pill status-<?= $profile['approval_status'] ?>"><?= ucfirst($profile['approval_status']) ?></span>

    <?php if ($errors): ?>
      <div class="flash flash-error" style="margin-top:16px"><?php foreach ($errors as $e) echo clean($e) . '<br>'; ?></div>
    <?php endif; ?>

    <form method="POST" data-validate novalidate style="margin-top:20px;max-width:600px">
      <div class="form-group"><label>Full Name</label><input type="text" value="<?= clean($me['full_name']) ?>" disabled></div>
      <div class="form-group"><label>Email</label><input type="text" value="<?= clean($me['email']) ?>" disabled></div>
      <div class="form-group"><label for="phone">Phone</label><input type="text" id="phone" name="phone" required value="<?= clean($me['phone']) ?>"></div>
      <div class="form-group"><label for="district">District</label><input type="text" id="district" name="district" value="<?= clean($me['district']) ?>"></div>
      <div class="form-group"><label for="address">Address</label><input type="text" id="address" name="address" value="<?= clean($me['address']) ?>"></div>
      <div class="form-group"><label for="specialization">Specialization</label><input type="text" id="specialization" name="specialization" required value="<?= clean($profile['specialization']) ?>"></div>
      <div class="form-group"><label for="experience_years">Years of Experience</label><input type="number" id="experience_years" name="experience_years" min="0" value="<?= (int)$profile['experience_years'] ?>"></div>
      <div class="form-group"><label for="consultation_fee">Consultation Fee (NPR)</label><input type="number" id="consultation_fee" name="consultation_fee" min="0" value="<?= clean($profile['consultation_fee']) ?>"></div>
      <div class="form-group"><label for="bio">Bio</label><textarea id="bio" name="bio"><?= clean($profile['bio']) ?></textarea></div>
      <button type="submit" class="btn btn-primary">Save Changes</button>
    </form>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
