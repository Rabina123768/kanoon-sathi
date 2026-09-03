<?php require_once __DIR__ . '/functions.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= isset($page_title) ? clean($page_title) . ' | ' . SITE_NAME : SITE_NAME ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Lora:wght@500;600;700&family=Source+Sans+3:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<header class="site-header">
  <div class="header-inner">
<a href="<?= BASE_URL ?>/index.php" class="brand">
    <img src="<?= BASE_URL ?>../logoo.png" style="width: 100px; height: 100px;" alt="Kanoon Sathi Logo" class="brand-logo">

    <span class="brand-text">Kanoon Sathi</span>
</a>
    <nav class="main-nav" id="mainNav">
      <a href="<?= BASE_URL ?>/index.php">Home</a>
      <a href="<?= BASE_URL ?>/user/search_documents.php">Document Guide</a>

      <?php if (!is_logged_in()): ?>
        <a href="<?= BASE_URL ?>/index.php#lawyers">Find a Lawyer</a>
        <a href="<?= BASE_URL ?>/auth/login.php">Log In</a>
        <a href="<?= BASE_URL ?>/auth/register.php" class="nav-cta">Sign Up</a>

      <?php elseif (current_role() === 'admin'): ?>
        <a href="<?= BASE_URL ?>/admin/dashboard.php">Dashboard</a>
        <a href="<?= BASE_URL ?>/admin/manage_lawyers.php">Lawyers</a>
        <a href="<?= BASE_URL ?>/admin/manage_users.php">Users</a>
        <a href="<?= BASE_URL ?>/admin/manage_documents.php">Documents</a>
        <a href="<?= BASE_URL ?>/auth/logout.php" class="nav-cta">Log Out</a>

      <?php elseif (current_role() === 'lawyer'): ?>
        <a href="<?= BASE_URL ?>/lawyer/dashboard.php">Dashboard</a>
        <a href="<?= BASE_URL ?>/lawyer/consultations.php">Requests</a>
        <a href="<?= BASE_URL ?>/lawyer/profile.php">My Profile</a>
        <a href="<?= BASE_URL ?>/auth/logout.php" class="nav-cta">Log Out</a>

      <?php else: ?>
        <a href="<?= BASE_URL ?>/user/dashboard.php">Dashboard</a>
        <a href="<?= BASE_URL ?>/user/book_consultation.php">Find a Lawyer</a>
        <a href="<?= BASE_URL ?>/user/my_consultations.php">My Requests</a>
        <a href="<?= BASE_URL ?>/auth/logout.php" class="nav-cta">Log Out</a>
      <?php endif; ?>
    </nav>

    <button class="nav-toggle" id="navToggle" aria-label="Toggle menu">&#9776;</button>
  </div>
</header>

<main class="site-main">
<?php $flash = get_flash(); if ($flash): ?>
  <div class="flash flash-<?= clean($flash['type']) ?>"><?= clean($flash['message']) ?></div>
<?php endif; ?>
