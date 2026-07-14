<?php
require_once __DIR__ . '/includes/functions.php';
$page_title = 'Home';

$categories = $pdo->query("SELECT * FROM document_categories ORDER BY id LIMIT 6")->fetchAll();

$lawyers = $pdo->query("
    SELECT u.id, u.full_name, l.specialization, l.experience_years, l.consultation_fee
    FROM lawyer_profiles l
    JOIN users u ON u.id = l.user_id
    WHERE l.approval_status = 'approved'
    ORDER BY l.experience_years DESC
    LIMIT 3
")->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<section class="hero">
  <div class="hero-inner">
    <div>
      <span class="hero-eyebrow">Nepal &middot; Legal Services Online</span>
      <h1>Justice, made reachable for every Nepali.</h1>
      <p class="lead">Kanoon Sathi connects you with verified lawyers across Nepal and
      guides you step-by-step through the documents you need for a birth certificate,
      citizenship, marriage registration, and more.</p>
      <div class="hero-actions">
        <a href="<?= BASE_URL ?>/user/search_documents.php" class="btn btn-gold">Search Document Requirements</a>
        <a href="<?= BASE_URL ?>/auth/register.php" class="btn btn-outline">Create Free Account</a>
      </div>
    </div>
    <div class="hero-seal">
      <div class="hero-seal-inner">
      <img src="logoo.png" alt="logo">
    </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">Document Guide</span>
      <h2>Know exactly what to bring, before you go</h2>
      <p>Search official requirements for common civil documents in Nepal — compiled
      from Ward Office and District Administration Office procedures.</p>
    </div>
    <div class="grid grid-3">
      <?php foreach ($categories as $cat): ?>
        <div class="doc-card">
          <span class="tag"><?= clean($cat['name']) ?></span>
          <h3><?= clean($cat['name']) ?></h3>
          <p>View the required documents, process steps, and estimated fees for
          <?= strtolower(clean($cat['name'])) ?> in Nepal.</p>
          <a href="<?= BASE_URL ?>/user/search_documents.php?category=<?= $cat['id'] ?>" class="btn btn-primary btn-sm">View Requirements &rarr;</a>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section section-alt" id="lawyers">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">Verified Professionals</span>
      <h2>Talk to a licensed lawyer</h2>
      <p>Every lawyer on Nyaya Sathi is reviewed and approved by our admin team
      before they can accept consultation requests.</p>
    </div>
    <div class="grid grid-3">
      <?php if ($lawyers): foreach ($lawyers as $lw): ?>
        <div class="lawyer-card">
          <div class="lawyer-avatar"><?= strtoupper(substr($lw['full_name'], 0, 1)) ?></div>
          <div>
            <h3><?= clean($lw['full_name']) ?></h3>
            <div class="spec"><?= clean($lw['specialization']) ?></div>
            <div class="meta"><?= (int)$lw['experience_years'] ?> yrs experience &middot; NPR <?= number_format($lw['consultation_fee']) ?>/session</div>
            <span class="verified-badge">&#10003; Admin Verified</span>
          </div>
        </div>
      <?php endforeach; else: ?>
        <p style="text-align:center;color:var(--ink-soft)">Lawyers will appear here once approved by the admin team.</p>
      <?php endif; ?>
    </div>
    <div style="text-align:center;margin-top:30px">
      <a href="<?= BASE_URL ?>/auth/register.php" class="btn btn-primary">See All Lawyers &mdash; Sign Up Free</a>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">How It Works</span>
      <h2>Three roles, one platform</h2>
    </div>
    <div class="grid grid-3">
      <div class="doc-card">
        <h3>Citizens</h3>
        <p>Search document requirements and book paid consultations with verified lawyers near you.</p>
      </div>
      <div class="doc-card">
        <h3>Lawyers</h3>
        <p>Register your license, get approved by our admin team, and receive consultation requests.</p>
      </div>
      <div class="doc-card">
        <h3>Admin</h3>
        <p>Review lawyer applications, manage users, and maintain the document requirement library.</p>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
