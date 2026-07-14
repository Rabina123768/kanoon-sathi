<?php
require_once __DIR__ . '/../includes/functions.php';
require_role('user');
$page_title = 'Find a Lawyer';

$errors = [];
$selectedLawyer = (int)($_GET['lawyer_id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $lawyerId = (int)($_POST['lawyer_id'] ?? 0);
    $subject  = trim($_POST['subject'] ?? '');
    $message  = trim($_POST['message'] ?? '');
    $prefDate = trim($_POST['preferred_date'] ?? '');

    if (!$lawyerId) $errors[] = 'Please select a lawyer.';
    if ($subject === '') $errors[] = 'Please enter a subject.';
    if ($message === '') $errors[] = 'Please describe your legal issue.';

    if (!$errors) {
        $stmt = $pdo->prepare("INSERT INTO consultations (user_id, lawyer_id, subject, message, preferred_date)
                               VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([
            current_user_id(), $lawyerId, clean($subject), clean($message),
            $prefDate ?: null
        ]);
        set_flash('success', 'Your consultation request has been sent!');
        redirect('/user/my_consultations.php');
    }
    $selectedLawyer = $lawyerId;
}

$lawyers = $pdo->query("
    SELECT u.id, u.full_name, u.district, l.specialization, l.experience_years, l.consultation_fee, l.bio
    FROM lawyer_profiles l
    JOIN users u ON u.id = l.user_id
    WHERE l.approval_status = 'approved' AND u.status = 'active'
    ORDER BY l.experience_years DESC
")->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<section class="section">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">Verified Lawyers</span>
      <h2>Choose a lawyer and send a request</h2>
    </div>

    <?php if ($errors): ?>
      <div class="flash flash-error"><?php foreach ($errors as $e) echo clean($e) . '<br>'; ?></div>
    <?php endif; ?>

    <div class="grid grid-3" style="margin-bottom:40px">
      <?php foreach ($lawyers as $lw): ?>
        <div class="lawyer-card" style="flex-direction:column">
          <div style="display:flex;gap:14px;align-items:center">
            <div class="lawyer-avatar"><?= strtoupper(substr($lw['full_name'], 0, 1)) ?></div>
            <div>
              <h3><?= clean($lw['full_name']) ?></h3>
              <div class="spec"><?= clean($lw['specialization']) ?></div>
            </div>
          </div>
          <p class="meta" style="margin-top:10px"><?= clean($lw['bio']) ?: 'Experienced legal professional serving clients across Nepal.' ?></p>
          <div class="meta"><?= (int)$lw['experience_years'] ?> yrs experience &middot; <?= clean($lw['district'] ?: 'Nepal') ?> &middot; NPR <?= number_format($lw['consultation_fee']) ?>/session</div>
          <a href="?lawyer_id=<?= $lw['id'] ?>#requestForm" class="btn btn-primary btn-sm" style="margin-top:12px">Request Consultation</a>
        </div>
      <?php endforeach; ?>
      <?php if (!$lawyers): ?>
        <p style="grid-column:1/-1;text-align:center;color:var(--ink-soft)">No approved lawyers yet. Please check back soon.</p>
      <?php endif; ?>
    </div>

    <?php if ($lawyers): ?>
    <div class="form-wrap" id="requestForm">
      <h2>Send Consultation Request</h2>
      <p class="sub">A licensed lawyer will review and respond to your request.</p>
      <form method="POST" data-validate novalidate>
        <div class="form-group">
          <label for="lawyer_id">Select Lawyer</label>
          <select id="lawyer_id" name="lawyer_id" required>
            <option value="">-- Choose a lawyer --</option>
            <?php foreach ($lawyers as $lw): ?>
              <option value="<?= $lw['id'] ?>" <?= $selectedLawyer === (int)$lw['id'] ? 'selected' : '' ?>>
                <?= clean($lw['full_name']) ?> (<?= clean($lw['specialization']) ?>)
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label for="subject">Subject</label>
          <input type="text" id="subject" name="subject" required placeholder="e.g. Property dispute with neighbor">
        </div>
        <div class="form-group">
          <label for="message">Describe Your Issue</label>
          <textarea id="message" name="message" required placeholder="Provide as much detail as you can..."></textarea>
        </div>
        <div class="form-group">
          <label for="preferred_date">Preferred Date (optional)</label>
          <input type="date" id="preferred_date" name="preferred_date">
        </div>
        <button type="submit" class="btn btn-primary btn-block">Send Request</button>
      </form>
    </div>
    <?php endif; ?>
  </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
