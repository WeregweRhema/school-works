<?php
/** CATUC CA System — Student dashboard (Iteration 1 shell) */
require __DIR__ . '/../includes/db.php';
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/functions.php';

require_role('student');

$page_title = 'Student Dashboard';
require __DIR__ . '/../includes/header.php';
?>

<main class="page">
  <div class="eyebrow">My Records</div>
  <h1 class="page-title">Student Dashboard</h1>
  <hr class="gold-bar">
  <p class="page-sub">Your CA totals, breakdown and final grades.</p>

  <div class="empty">
    Results views arrive in Iterations 2–3 (Days 6–9).
  </div>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
