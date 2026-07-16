<?php
require_once __DIR__ . '/../includes/functions.php';
$page_title = 'Log In';

if (is_logged_in()) redirect('/index.php');

$errors = [];
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $errors[] = 'Please enter both email and password.';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([strtolower($email)]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password'])) {
            $errors[] = 'Invalid email or password.';
        } elseif ($user['status'] !== 'active') {
            $errors[] = 'Your account has been ' . $user['status'] . '. Please contact support.';
        } else {
            // Lawyer-specific approval check
            if ($user['role'] === 'lawyer') {
                $stmt2 = $pdo->prepare("SELECT approval_status FROM lawyer_profiles WHERE user_id = ?");
                $stmt2->execute([$user['id']]);
                $profile = $stmt2->fetch();
                if ($profile && $profile['approval_status'] === 'pending') {
                    $errors[] = 'Your lawyer profile is still pending admin approval.';
                } elseif ($profile && $profile['approval_status'] === 'rejected') {
                    $errors[] = 'Your lawyer application was rejected. Contact support for details.';
                }
            }
        }

        if (!$errors) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['full_name'] = $user['full_name'];

            set_flash('success', 'Welcome back, ' . $user['full_name'] . '!');
            if ($user['role'] === 'admin') redirect('/admin/dashboard.php');
            elseif ($user['role'] === 'lawyer') redirect('/lawyer/dashboard.php');
            else redirect('/user/dashboard.php');
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="form-wrap">
  <h2>Welcome Back</h2>
  <p class="sub">Log in to continue to Kanoon Sathi.</p>

  <?php if ($errors): ?>
    <div class="flash flash-error" style="margin:0 0 18px">
      <?php foreach ($errors as $err) echo clean($err) . '<br>'; ?>
    </div>
  <?php endif; ?>

  <form method="POST" data-validate novalidate>
    <div class="form-group">
      <label for="email">Email Address</label>
      <input type="email" id="email" name="email" required value="<?= clean($email) ?>">
    </div>
    <div class="form-group">
      <label for="password">Password</label>
      <input type="password" id="password" name="password" required>
    </div>
    <button type="submit" class="btn btn-primary btn-block">Log In</button>
  </form>

  <p class="form-foot">Don't have an account? <a href="<?= BASE_URL ?>/auth/register.php">Sign up here</a></p>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
