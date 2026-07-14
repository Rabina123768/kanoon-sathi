<?php
require_once __DIR__ . '/../includes/functions.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("
    SELECT r.*, c.name AS category_name FROM document_requirements r
    JOIN document_categories c ON c.id = r.category_id
    WHERE r.id = ?
");
$stmt->execute([$id]);
$doc = $stmt->fetch();

if (!$doc) {
    set_flash('error', 'That document guide could not be found.');
    redirect('/user/search_documents.php');
}

$page_title = $doc['title'];
require_once __DIR__ . '/../includes/header.php';

function to_list($text) {
    $lines = array_filter(array_map('trim', explode("\n", $text)));
    echo '<ul>';
    foreach ($lines as $line) echo '<li>' . clean($line) . '</li>';
    echo '</ul>';
}
?>

<section class="section">
  <div class="container" style="max-width:820px">
    <span class="tag"><?= clean($doc['category_name']) ?></span>
    <h1><?= clean($doc['title']) ?></h1>

    <div class="req-detail">
      <p><?= clean($doc['description']) ?></p>

      <div class="req-meta">
        <div><strong>Responsible Office</strong><span><?= clean($doc['responsible_office'] ?: 'N/A') ?></span></div>
        <div><strong>Estimated Fee</strong><span><?= clean($doc['fee_estimate'] ?: 'N/A') ?></span></div>
        <div><strong>Processing Time</strong><span><?= clean($doc['processing_time'] ?: 'N/A') ?></span></div>
      </div>

      <h3>Documents Required</h3>
      <?php to_list($doc['requirements_list']); ?>

      <?php if ($doc['process_steps']): ?>
        <h3>Step-by-Step Process</h3>
        <?php to_list($doc['process_steps']); ?>
      <?php endif; ?>

      <div style="margin-top:26px;padding-top:20px;border-top:1px dashed var(--border)">
        <p style="color:var(--ink-soft);margin-bottom:14px">Need help preparing these documents or navigating the office process?</p>
        <a href="<?= BASE_URL ?>/user/book_consultation.php" class="btn btn-primary">Talk to a Lawyer</a>
        <a href="<?= BASE_URL ?>/user/search_documents.php" class="btn btn-outline" style="color:var(--navy);border-color:var(--border)">&larr; Back to Guide</a>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
