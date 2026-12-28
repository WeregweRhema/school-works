<?php
/**
 * CATUC CA System — Student dashboard (v1.1: self-enrollment overview)
 */
require __DIR__ . '/../includes/db.php';
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/functions.php';

require_role('student');

$counts = [
    'available' => $pdo->query('SELECT COUNT(*) FROM courses WHERE available = 1')->fetchColumn(),
    'mine'      => 0,
    'released'  => 0,
];
$stmt = $pdo->prepare(
    'SELECT COUNT(*) FROM enrollment e
       JOIN students s ON s.id = e.student_id
      WHERE s.user_id = ?'
);
$stmt->execute([$_SESSION['user_id']]);
$counts['mine'] = $stmt->fetchColumn();

$stmt = $pdo->prepare(
    'SELECT COUNT(*) FROM final_grades f
       JOIN students s ON s.id = f.student_id
      WHERE s.user_id = ?'
);
$stmt->execute([$_SESSION['user_id']]);
$counts['released'] = $stmt->fetchColumn();

$page_title = 'Student Dashboard';
require __DIR__ . '/../includes/header.php';
require __DIR__ . '/_nav.php';
?>

<main class="page">
  <div class="eyebrow">My Records</div>
  <h1 class="page-title">Student Dashboard</h1>
  <hr class="gold-bar">
  <p class="page-sub">Your enrollment and — once released — your CA totals and final grades.</p>

  <table class="table mb-32 narrow">
    <tbody>
      <tr><td>Courses available</td><td class="num"><?= (int)$counts['available'] ?></td></tr>
      <tr><td>My enrollments</td><td class="num"><?= (int)$counts['mine'] ?></td></tr>
      <tr><td>Released results</td><td class="num"><?= (int)$counts['released'] ?></td></tr>
    </tbody>
  </table>

  <table class="table narrow">
    <thead>
      <tr><th>Quick action</th><th></th></tr>
    </thead>
    <tbody>
      <tr>
        <td>Browse and enroll in courses</td>
        <td class="num"><a class="btn btn-outline btn-sm" href="courses.php">Available Courses</a></td>
      </tr>
      <tr>
        <td>See my attendance, CA and exam totals</td>
        <td class="num"><a class="btn btn-outline btn-sm" href="results.php">My Results</a></td>
      </tr>
    </tbody>
  </table>

  <p class="hint">Grades (A/B/C/D/F) arrive with final compilation (Iteration 3).</p>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
