<?php
require_once __DIR__ . '/../includes/functions.php';
$page_title = 'Create Account';

if (is_logged_in()) redirect('/index.php');

$errors = [];
$old = ['full_name' => '', 'email' => '', 'phone' => '', 'address' => '', 'district' => '',
        'role' => 'user', 'license_number' => '', 'specialization' => '', 'experience_years' => '',
        'bio' => '', 'consultation_fee' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($old as $key => $default) {
        $old[$key] = trim($_POST[$key] ?? $default);
    }
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    // ----- Validation -----
    if ($old['full_name'] === '') $errors[] = 'Full name is required.';
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'A valid email is required.';
    if ($old['phone'] === '') $errors[] = 'Phone number is required.';
    if (strlen($password) < 6) $errors[] = 'Password must be at least 6 characters.';
    if ($password !== $confirm) $errors[] = 'Passwords do not match.';
    if (!in_array($old['role'], ['user', 'lawyer'], true)) $errors[] = 'Invalid role selected.';

    if ($old['role'] === 'lawyer') {
        if ($old['license_number'] === '') $errors[] = 'License number is required for lawyers.';
        if ($old['specialization'] === '') $errors[] = 'Specialization is required for lawyers.';
        if ($old['consultation_fee'] === '' || !is_numeric($old['consultation_fee'])) $errors[] = 'A valid consultation fee is required.';
    }

    // ----- Check duplicate email -----
    if (!$errors) {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$old['email']]);
        if ($stmt->fetch()) $errors[] = 'An account with this email already exists.';
    }

    // ----- Insert -----
    if (!$errors) {
        try {
            $pdo->beginTransaction();

            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (full_name, email, phone, password, role, address, district)
                                   VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([
                clean($old['full_name']), strtolower($old['email']), clean($old['phone']),
                $hashed, $old['role'], clean($old['address']), clean($old['district'])
            ]);
            $userId = $pdo->lastInsertId();

            if ($old['role'] === 'lawyer') {
                $stmt = $pdo->prepare("INSERT INTO lawyer_profiles
                    (user_id, license_number, specialization, experience_years, bio, consultation_fee)
                    VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->execute([
                    $userId, clean($old['license_number']), clean($old['specialization']),
                    (int)$old['experience_years'], clean($old['bio']), (float)$old['consultation_fee']
                ]);
            }

            $pdo->commit();

            if ($old['role'] === 'lawyer') {
                set_flash('success', 'Registration submitted! Your lawyer profile is pending admin approval. We will notify you once verified.');
            } else {
                set_flash('success', 'Account created successfully. Please log in.');
            }
            redirect('/auth/login.php');
        } catch (Exception $e) {
            $pdo->rollBack();
            $errors[] = 'Something went wrong. Please try again.';
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="form-wrap wide">
  <h2>Create Your Account</h2>
  <p class="sub">Join as a citizen seeking help, or register as a lawyer to offer services.</p>

  <?php if ($errors): ?>
    <div class="flash flash-error" style="margin:0 0 18px">
      <?php foreach ($errors as $err) echo clean($err) . '<br>'; ?>
    </div>
  <?php endif; ?>

  <form method="POST" data-validate novalidate>
    <div class="role-toggle">
      <label><input type="radio" name="role" value="user" <?= $old['role'] === 'user' ? 'checked' : '' ?>><span>I need legal help</span></label>
      <label><input type="radio" name="role" value="lawyer" <?= $old['role'] === 'lawyer' ? 'checked' : '' ?>><span>I am a Lawyer</span></label>
    </div>

    <div class="form-group">
      <label for="full_name">Full Name</label>
      <input type="text" id="full_name" name="full_name" required value="<?= clean($old['full_name']) ?>">
    </div>

    <div class="form-group">
      <label for="email">Email Address</label>
      <input type="email" id="email" name="email" required value="<?= clean($old['email']) ?>">
    </div>

    <div class="form-group">
      <label for="phone">Phone Number</label>
      <input type="text" id="phone" name="phone" required value="<?= clean($old['phone']) ?>">
    </div>

    <div class="form-group">
      <label for="district">District</label>
      <input type="text" id="district" name="district" placeholder="e.g. Kathmandu" value="<?= clean($old['district']) ?>">
    </div>

    <div class="form-group">
      <label for="address">Address</label>
      <input type="text" id="address" name="address" placeholder="Municipality / Ward No." value="<?= clean($old['address']) ?>">
    </div>

    <div class="form-group">
      <label for="password">Password</label>
      <input type="password" id="password" name="password" required minlength="6">
    </div>

    <div class="form-group">
      <label for="confirm_password">Confirm Password</label>
      <input type="password" id="confirm_password" name="confirm_password" required minlength="6">
    </div>

    <div class="conditional-fields <?= $old['role'] === 'lawyer' ? 'active' : '' ?>" id="lawyerFields">
      <h4 style="margin-bottom:14px">Lawyer Verification Details</h4>

      <div class="form-group">
        <label for="license_number">Bar Council License Number</label>
        <input type="text" id="license_number" name="license_number" value="<?= clean($old['license_number']) ?>">
      </div>

      <div class="form-group">
        <label for="specialization">Specialization</label>
        <input type="text" id="specialization" name="specialization" placeholder="e.g. Family Law, Property Law" value="<?= clean($old['specialization']) ?>">
      </div>

      <div class="form-group">
        <label for="experience_years">Years of Experience</label>
        <input type="number" id="experience_years" name="experience_years" min="0" value="<?= clean($old['experience_years']) ?>">
      </div>

      <div class="form-group">
        <label for="consultation_fee">Consultation Fee (NPR per session)</label>
        <input type="number" id="consultation_fee" name="consultation_fee" min="0" value="<?= clean($old['consultation_fee']) ?>">
      </div>

      <div class="form-group">
        <label for="bio">Short Bio</label>
        <textarea id="bio" name="bio" placeholder="Briefly describe your practice and experience..."><?= clean($old['bio']) ?></textarea>
        <p class="hint">Your profile will be reviewed by our admin team before it goes live.</p>
      </div>
    </div>

    <button type="submit" class="btn btn-primary btn-block">Create Account</button>
  </form>

  <p class="form-foot">Already have an account? <a href="<?= BASE_URL ?>/auth/login.php">Log in here</a></p>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
