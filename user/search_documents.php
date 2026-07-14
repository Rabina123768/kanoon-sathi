<?php
require_once __DIR__ . '/../includes/functions.php';
$page_title = 'Document Requirement Guide';

$categories = $pdo->query("SELECT * FROM document_categories ORDER BY name")->fetchAll();

$search = trim($_GET['q'] ?? '');
$categoryId = isset($_GET['category']) ? (int)$_GET['category'] : 0;

$sql = "SELECT r.*, c.name AS category_name FROM document_requirements r
        JOIN document_categories c ON c.id = r.category_id WHERE 1=1";
$params = [];

if ($search !== '') {
    $sql .= " AND MATCH(r.title, r.description, r.requirements_list) AGAINST (? IN NATURAL LANGUAGE MODE)";
    $params[] = $search;
}
if ($categoryId > 0) {
    $sql .= " AND r.category_id = ?";
    $params[] = $categoryId;
}
$sql .= " ORDER BY r.title";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$results = $stmt->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<section class="section">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">Document Guide</span>
      <h2>What documents do you need?</h2>
      <p>Search by document type — birth certificate, citizenship, marriage
      registration, and more — to see the exact requirements and process.</p>
    </div>

    <form class="search-bar" method="GET">
      <input type="text" id="docSearchInput" name="q" placeholder="Search e.g. 'birth certificate'..." value="<?= clean($search) ?>">
      <button type="submit" class="btn btn-primary">Search</button>
    </form>

    <div class="filter-chips">
      <button type="button" data-category="all" class="<?= $categoryId === 0 ? 'active' : '' ?>" onclick="location.href='?category=0<?= $search ? '&q='.urlencode($search) : '' ?>'">All</button>
      <?php foreach ($categories as $cat): ?>
        <button type="button" data-category="<?= $cat['id'] ?>" class="<?= $categoryId === (int)$cat['id'] ? 'active' : '' ?>"
          onclick="location.href='?category=<?= $cat['id'] ?><?= $search ? '&q='.urlencode($search) : '' ?>'">
          <?= clean($cat['name']) ?>
        </button>
      <?php endforeach; ?>
    </div>

    <div class="grid grid-3">
      <?php if ($results): foreach ($results as $doc): ?>
        <div class="doc-card" data-category="<?= $doc['category_id'] ?>">
          <span class="tag"><?= clean($doc['category_name']) ?></span>
          <h3><?= clean($doc['title']) ?></h3>
          <p><?= clean(mb_strimwidth($doc['description'], 0, 110, '...')) ?></p>
          <a href="<?= BASE_URL ?>/user/document_details.php?id=<?= $doc['id'] ?>" class="btn btn-primary btn-sm">View Full Requirements &rarr;</a>
        </div>
      <?php endforeach; else: ?>
        <p style="grid-column:1/-1;text-align:center;color:var(--ink-soft)">
          No matching document guide found. Try a different keyword or category.
        </p>
      <?php endif; ?>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
