<?php
require_once __DIR__ . '/../includes/functions.php';
$page_title = 'Create Account';

if (is_logged_in()) redirect('/index.php');

$errors = [];

$old = [
    'full_name' => '',
    'email' => '',
    'phone' => '',
    'address' => '',
    'district' => '',
    'role' => 'user',
    'license_number' => '',
    'specialization' => '',
    'experience_years' => '',
    'bio' => '',
    'consultation_fee' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    foreach ($old as $key => $default) {
        $old[$key] = trim($_POST[$key] ?? $default);
    }

    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';


    // =========================
    // FULL NAME
    // =========================
    if ($old['full_name'] === '') {
        $errors['full_name'][] =
            'This field is required. Please enter your full name.';
    }


    // =========================
    // EMAIL
    // =========================
    if ($old['email'] === '') {
        $errors['email'][] =
            'This field is required. Please enter your email address.';
    } elseif (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'][] =
            'Please enter a valid email address.';
    }


    // =========================
    // PHONE
    // =========================
    if ($old['phone'] === '') {
        $errors['phone'][] =
            'This field is required. Please enter your phone number.';
    } elseif (!preg_match('/^(97|98)[0-9]{8}$/', $old['phone'])) {
        $errors['phone'][] =
            'Please enter a valid 10-digit phone number starting with 97 or 98.';
    }


    // =========================
    // DISTRICT
    // =========================
    if ($old['district'] === '') {
        $errors['district'][] =
            'This field is required. Please enter your district.';
    }


    // =========================
    // ADDRESS
    // =========================
    if ($old['address'] === '') {
        $errors['address'][] =
            'This field is required. Please enter your address.';
    }


    // =========================
    // PASSWORD
    // =========================
    if ($password === '') {

        $errors['password'][] =
            'This field is required. Please create a password.';

    } else {

        if (strlen($password) < 8) {
            $errors['password'][] =
                'Password must be at least 8 characters long.';
        }

        if (!preg_match('/[A-Z]/', $password)) {
            $errors['password'][] =
                'Add at least one capital letter (A-Z).';
        }

        if (!preg_match('/[0-9]/', $password)) {
            $errors['password'][] =
                'Add at least one number (0-9).';
        }

        if (!preg_match('/[^A-Za-z0-9]/', $password)) {
            $errors['password'][] =
                'Add at least one special character, such as @, # or !.';
        }
    }


    // =========================
    // CONFIRM PASSWORD
    // =========================
    if ($confirm === '') {

        $errors['confirm_password'][] =
            'This field is required. Please confirm your password.';

    } elseif ($password !== $confirm) {

        $errors['confirm_password'][] =
            'Please make sure both passwords are the same.';
    }


    // =========================
    // ROLE
    // =========================
    if (!in_array($old['role'], ['user', 'lawyer'], true)) {
        $errors['role'][] =
            'Please select an account type.';
    }


    // =========================
    // LAWYER VALIDATION
    // =========================
    if ($old['role'] === 'lawyer') {

        if ($old['license_number'] === '') {
            $errors['license_number'][] =
                'This field is required. Please enter your Bar Council license number.';
        }

        if ($old['specialization'] === '') {
            $errors['specialization'][] =
                'This field is required. Please enter your area of specialization.';
        }

        if ($old['experience_years'] === '') {
            $errors['experience_years'][] =
                'This field is required. Please enter your years of experience.';
        } elseif (
            !is_numeric($old['experience_years']) ||
            $old['experience_years'] < 0
        ) {
            $errors['experience_years'][] =
                'Please enter a valid number of years.';
        }

        if ($old['consultation_fee'] === '') {
            $errors['consultation_fee'][] =
                'This field is required. Please enter your consultation fee.';
        } elseif (
            !is_numeric($old['consultation_fee']) ||
            $old['consultation_fee'] < 0
        ) {
            $errors['consultation_fee'][] =
                'Please enter a valid consultation fee.';
        }
    }


    // =========================
    // CHECK DUPLICATE EMAIL
    // =========================
    if (!isset($errors['email']) && $old['email'] !== '') {

        $stmt = $pdo->prepare(
            "SELECT id FROM users WHERE email = ?"
        );

        $stmt->execute([$old['email']]);

        if ($stmt->fetch()) {
            $errors['email'][] =
                'This email is already registered. Please use a different email address.';
        }
    }


    // =========================
    // INSERT DATA
    // =========================
    if (empty($errors)) {

        try {

            $pdo->beginTransaction();

            $hashed = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare(
                "INSERT INTO users
                (full_name, email, phone, password, role, address, district)
                VALUES (?, ?, ?, ?, ?, ?, ?)"
            );

            $stmt->execute([
                clean($old['full_name']),
                strtolower($old['email']),
                clean($old['phone']),
                $hashed,
                $old['role'],
                clean($old['address']),
                clean($old['district'])
            ]);

            $userId = $pdo->lastInsertId();


            if ($old['role'] === 'lawyer') {

                $stmt = $pdo->prepare(
                    "INSERT INTO lawyer_profiles
                    (user_id, license_number, specialization,
                     experience_years, bio, consultation_fee)
                    VALUES (?, ?, ?, ?, ?, ?)"
                );

                $stmt->execute([
                    $userId,
                    clean($old['license_number']),
                    clean($old['specialization']),
                    (int)$old['experience_years'],
                    clean($old['bio']),
                    (float)$old['consultation_fee']
                ]);
            }


            $pdo->commit();


            if ($old['role'] === 'lawyer') {

                set_flash(
                    'success',
                    'Registration submitted! Your lawyer profile is pending admin approval. We will notify you once verified.'
                );

            } else {

                set_flash(
                    'success',
                    'Account created successfully. Please log in.'
                );
            }


            redirect('/auth/login.php');


        } catch (Exception $e) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            $errors['general'][] =
                'We could not create your account right now. Please try again.';
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="form-wrap wide">

  <h2>Create Your Account</h2>

  <p class="sub">
    Join as a citizen seeking help, or register as a lawyer to offer services.
  </p>


  <?php if (!empty($errors['general'])): ?>

    <div class="flash flash-error" style="margin:0 0 18px">

      <?php foreach ($errors['general'] as $error): ?>

        <div><?= clean($error) ?></div>

      <?php endforeach; ?>

    </div>

  <?php endif; ?>


  <form method="POST" data-validate novalidate>


    <!-- ROLE -->

    <div class="role-toggle">

      <label>

        <input
          type="radio"
          name="role"
          value="user"
          <?= $old['role'] === 'user' ? 'checked' : '' ?>
        >

        <span>I need legal help</span>

      </label>


      <label>

        <input
          type="radio"
          name="role"
          value="lawyer"
          <?= $old['role'] === 'lawyer' ? 'checked' : '' ?>
        >

        <span>I am a Lawyer</span>

      </label>

    </div>


    <!-- FULL NAME -->

    <div class="form-group">

      <label for="full_name">Full Name</label>

      <input
        type="text"
        id="full_name"
        name="full_name"
        value="<?= clean($old['full_name']) ?>"
      >

      <?php if (!empty($errors['full_name'])): ?>

        <div class="field-error">

          <?php foreach ($errors['full_name'] as $error): ?>

            <div><?= clean($error) ?></div>

          <?php endforeach; ?>

        </div>

      <?php endif; ?>

    </div>


    <!-- EMAIL -->

    <div class="form-group">

      <label for="email">Email Address</label>

      <input
        type="email"
        id="email"
        name="email"
        value="<?= clean($old['email']) ?>"
      >

      <?php if (!empty($errors['email'])): ?>

        <div class="field-error">

          <?php foreach ($errors['email'] as $error): ?>

            <div><?= clean($error) ?></div>

          <?php endforeach; ?>

        </div>

      <?php endif; ?>

    </div>


    <!-- PHONE -->

    <div class="form-group">

      <label for="phone">Phone Number</label>

      <input
        type="text"
        id="phone"
        name="phone"
        value="<?= clean($old['phone']) ?>"
      >

      <?php if (!empty($errors['phone'])): ?>

        <div class="field-error">

          <?php foreach ($errors['phone'] as $error): ?>

            <div><?= clean($error) ?></div>

          <?php endforeach; ?>

        </div>

      <?php endif; ?>

    </div>


    <!-- DISTRICT -->

    <div class="form-group">

      <label for="district">District</label>

      <input
        type="text"
        id="district"
        name="district"
        placeholder="e.g. Kathmandu"
        value="<?= clean($old['district']) ?>"
      >

      <?php if (!empty($errors['district'])): ?>

        <div class="field-error">

          <?php foreach ($errors['district'] as $error): ?>

            <div><?= clean($error) ?></div>

          <?php endforeach; ?>

        </div>

      <?php endif; ?>

    </div>


    <!-- ADDRESS -->

    <div class="form-group">

      <label for="address">Address</label>

      <input
        type="text"
        id="address"
        name="address"
        placeholder="Municipality / Ward No."
        value="<?= clean($old['address']) ?>"
      >

      <?php if (!empty($errors['address'])): ?>

        <div class="field-error">

          <?php foreach ($errors['address'] as $error): ?>

            <div><?= clean($error) ?></div>

          <?php endforeach; ?>

        </div>

      <?php endif; ?>

    </div>


    <!-- PASSWORD -->

    <div class="form-group">

      <label for="password">Password</label>

      <input
        type="password"
        id="password"
        name="password"
        minlength="8"
      >

      <?php if (!empty($errors['password'])): ?>

        <div class="field-error">

          <?php foreach ($errors['password'] as $error): ?>

            <div><?= clean($error) ?></div>

          <?php endforeach; ?>

        </div>

      <?php endif; ?>

    </div>


    <!-- CONFIRM PASSWORD -->

    <div class="form-group">

      <label for="confirm_password">Confirm Password</label>

      <input
        type="password"
        id="confirm_password"
        name="confirm_password"
        minlength="8"
      >

      <?php if (!empty($errors['confirm_password'])): ?>

        <div class="field-error">

          <?php foreach ($errors['confirm_password'] as $error): ?>

            <div><?= clean($error) ?></div>

          <?php endforeach; ?>

        </div>

      <?php endif; ?>

    </div>


    <!-- LAWYER FIELDS -->

    <div
      class="conditional-fields <?= $old['role'] === 'lawyer' ? 'active' : '' ?>"
      id="lawyerFields"
    >

      <h4 style="margin-bottom:14px">
        Lawyer Verification Details
      </h4>


      <!-- LICENSE -->

      <div class="form-group">

        <label for="license_number">
          Bar Council License Number
        </label>

        <input
          type="text"
          id="license_number"
          name="license_number"
          value="<?= clean($old['license_number']) ?>"
        >

        <?php if (!empty($errors['license_number'])): ?>

          <div class="field-error">

            <?php foreach ($errors['license_number'] as $error): ?>

              <div><?= clean($error) ?></div>

            <?php endforeach; ?>

          </div>

        <?php endif; ?>

      </div>


      <!-- SPECIALIZATION -->

      <div class="form-group">

        <label for="specialization">
          Specialization
        </label>

        <input
          type="text"
          id="specialization"
          name="specialization"
          placeholder="e.g. Family Law, Property Law"
          value="<?= clean($old['specialization']) ?>"
        >

        <?php if (!empty($errors['specialization'])): ?>

          <div class="field-error">

            <?php foreach ($errors['specialization'] as $error): ?>

              <div><?= clean($error) ?></div>

            <?php endforeach; ?>

          </div>

        <?php endif; ?>

      </div>


      <!-- EXPERIENCE -->

      <div class="form-group">

        <label for="experience_years">
          Years of Experience
        </label>

        <input
          type="number"
          id="experience_years"
          name="experience_years"
          min="0"
          value="<?= clean($old['experience_years']) ?>"
        >

        <?php if (!empty($errors['experience_years'])): ?>

          <div class="field-error">

            <?php foreach ($errors['experience_years'] as $error): ?>

              <div><?= clean($error) ?></div>

            <?php endforeach; ?>

          </div>

        <?php endif; ?>

      </div>


      <!-- CONSULTATION FEE -->

      <div class="form-group">

        <label for="consultation_fee">
          Consultation Fee (NPR per session)
        </label>

        <input
          type="number"
          id="consultation_fee"
          name="consultation_fee"
          min="0"
          value="<?= clean($old['consultation_fee']) ?>"
        >

        <?php if (!empty($errors['consultation_fee'])): ?>

          <div class="field-error">

            <?php foreach ($errors['consultation_fee'] as $error): ?>

              <div><?= clean($error) ?></div>

            <?php endforeach; ?>

          </div>

        <?php endif; ?>

      </div>


      <!-- BIO -->

      <div class="form-group">

        <label for="bio">Short Bio</label>

        <textarea
          id="bio"
          name="bio"
          placeholder="Briefly describe your practice and experience..."
        ><?= clean($old['bio']) ?></textarea>

        <p class="hint">
          Your profile will be reviewed by our admin team before it goes live.
        </p>

      </div>

    </div>


    <button type="submit" class="btn btn-primary btn-block">
      Create Account
    </button>

  </form>


  <p class="form-foot">

    Already have an account?

    <a href="<?= BASE_URL ?>/auth/login.php">
      Log in here
    </a>

  </p>

</div>


<style>
.field-error {
    color: #dc3545;
    font-size: 13px;
    margin: 5px 0 0;
    display: block;
}
</style>


<?php require_once __DIR__ . '/../includes/footer.php'; ?>
