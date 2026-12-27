<?php
/**
 * CATUC CA System — shared letterhead shell (top of every page)
 *
 * Usage (from a page one folder deep, e.g. admin/index.php):
 *   require __DIR__ . '/../includes/db.php';      // BASE_URL + $pdo
 *   require __DIR__ . '/../includes/auth.php';    // session + guards
 *   require __DIR__ . '/../includes/functions.php';
 *   require_login();  // or require_role('lecturer');
 *   $page_title = 'Score Entry';
 *   require __DIR__ . '/../includes/header.php';
 */
$cu = current_user();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars($page_title ?? 'CA System') ?> · CATUC</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Libre+Baskerville:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>

<header class="letterhead">
  <div class="letterhead-inner">
    <img class="crest" src="<?= BASE_URL ?>/assets/img/catuc-logo.svg" alt="CATUC crest">
    <div>
      <div class="brand-name">Catholic University of Cameroon</div>
      <div class="brand-sub">Bamenda &middot; Fides &middot; Ratio &middot; Sapientia</div>
    </div>
    <span class="system-name">Continuous Assessment System</span>
    <?php if ($cu['id']): ?>
    <div class="letterhead-user">
      <span><strong><?= htmlspecialchars($cu['name']) ?></strong> &middot; <?= htmlspecialchars(ucfirst($cu['role'])) ?></span>
      <a class="btn btn-outline" href="<?= BASE_URL ?>/logout.php">Logout</a>
    </div>
    <?php endif; ?>
  </div>
</header>
