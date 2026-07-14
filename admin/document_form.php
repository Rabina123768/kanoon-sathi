<?php
require_once __DIR__ . '/../includes/functions.php';
require_role('admin');

$id = (int)($_GET['id'] ?? 0);
$isEdit = $id > 0;
$page_title = $isEdit ? 'Edit Document Guide' : 'Add Document Guide';

$doc = [
    'category_id' => '', 'title' => '', 'description' => '', 'requirements_list' => '',
    'process_steps' => '', 'responsible_office' => '', 'fee_estimate' => '', 'processing_time' => ''
];

if ($isEdit) {
    $stmt = $pdo->prepare("SELECT * FROM document_requirements WHERE id = ?");
    $stmt->execute([$id]);
    $existing = $stmt->fetch();
    if (!$existing) { set_flash('error', 'Document guide not found.'); redirect('/admin/manage_documents.php'); }
    $doc = $existing;
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (['category_id','title','description','requirements_list','process_steps','responsible_office','fee_estimate','processing_time'] as $field) {
        $doc[$field] = trim($_POST[$field] ?? '');
    }

    if (!$doc['category_id']) $errors[] = 'Please select a category.';
    if ($doc['title'] === '') $errors[] = 'Title is required.';
    if ($doc['description'] === '') $errors[] = 'Description is required.';
    if ($doc['requirements_list'] === '') $errors[] = 'Requirements list is required.';

    if (!$errors) {
        if ($isEdit) {
            $stmt = $pdo->prepare("UPDATE document_requirements SET
                category_id=?, title=?, description=?, requirements_list=?, process_steps=?,
                responsible_office=?, fee_estimate=?, processing_time=? WHERE id=?");
            $stmt->execute([
                (int)$doc['category_id'], clean($doc['title']), clean($doc['description']),
                clean($doc['requirements_list']), clean($doc['process_steps']),
                clean($doc['responsible_office']), clean($doc['fee_estimate']), clean($doc['processing_time']), $id
            ]);
            set_flash('success', 'Document guide updated.');
        } else {
            $stmt = $pdo->prepare("INSERT INTO document_requirements
                (category_id, title, description, requirements_list, process_steps, responsible_office, fee_estimate, processing_time, created_by)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([
                (int)$doc['category_id'], clean($doc['title']), clean($doc['description']),
                clean($doc['requirements_list']), clean($doc['process_steps']),
                clean($doc['responsible_office']), clean($doc['fee_estimate']), clean($doc['processing_time']),
                current_user_id()
            ]);
            set_flash('success', 'Document guide added.');
        }
        redirect('/admin/manage_documents.php');
    }
}

$categories = $pdo->query("SELECT * FROM document_categories ORDER BY name")->fetchAll();
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container" style="max-width:760px;padding-top:40px;padding-bottom:60px">
  <h1><?= $isEdit ? 'Edit' : 'Add' ?> Document Guide</h1>

  <?php if ($errors): ?>
    <div class="flash flash-error"><?php foreach ($errors as $e) echo clean($e) . '<br>'; ?></div>
  <?php endif; ?>

  <form method="POST" data-validate novalidate class="req-detail">
    <div class="form-group">
      <label for="category_id">Category</label>
      <select id="category_id" name="category_id" required>
        <option value="">-- Select category --</option>
        <?php foreach ($categories as $cat): ?>
          <option value="<?= $cat['id'] ?>" <?= (int)$doc['category_id'] === (int)$cat['id'] ? 'selected' : '' ?>><?= clean($cat['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="form-group">
      <label for="title">Title</label>
      <input type="text" id="title" name="title" required value="<?= clean($doc['title']) ?>">
    </div>
    <div class="form-group">
      <label for="description">Description</label>
      <textarea id="description" name="description" required><?= clean($doc['description']) ?></textarea>
    </div>
    <div class="form-group">
      <label for="requirements_list">Documents Required <span class="hint">(one per line)</span></label>
      <textarea id="requirements_list" name="requirements_list" required style="min-height:130px"><?= clean($doc['requirements_list']) ?></textarea>
    </div>
    <div class="form-group">
      <label for="process_steps">Process Steps <span class="hint">(one per line)</span></label>
      <textarea id="process_steps" name="process_steps" style="min-height:130px"><?= clean($doc['process_steps']) ?></textarea>
    </div>
    <div class="form-group">
      <label for="responsible_office">Responsible Office</label>
      <input type="text" id="responsible_office" name="responsible_office" value="<?= clean($doc['responsible_office']) ?>">
    </div>
    <div class="form-group">
      <label for="fee_estimate">Fee Estimate</label>
      <input type="text" id="fee_estimate" name="fee_estimate" value="<?= clean($doc['fee_estimate']) ?>">
    </div>
    <div class="form-group">
      <label for="processing_time">Processing Time</label>
      <input type="text" id="processing_time" name="processing_time" value="<?= clean($doc['processing_time']) ?>">
    </div>
    <button type="submit" class="btn btn-primary"><?= $isEdit ? 'Update' : 'Save' ?> Guide</button>
    <a href="<?= BASE_URL ?>/admin/manage_documents.php" class="btn btn-outline" style="color:var(--navy);border-color:var(--border)">Cancel</a>
  </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
