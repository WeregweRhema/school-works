<?php
/** CATUC CA System — Lecturer dashboard (Iteration 1 shell) */
require __DIR__ . '/../includes/db.php';
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/functions.php';

require_role('lecturer');

$page_title = 'Lecturer Dashboard';
require __DIR__ . '/../includes/header.php';
?>

<main class="page">
  <div class="eyebrow">Teaching</div>
  <h1 class="page-title">Lecturer Dashboard</h1>
  <hr class="gold-bar">
  <p class="page-sub">Your courses, assessments and score entry.</p>

  <div class="empty">
    Course list and score entry arrive in Iteration 1 (Days 3–5).
  </div>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
