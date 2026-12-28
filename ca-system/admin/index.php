<?php
/** CATUC CA System — Admin dashboard (Iteration 1) */
require __DIR__ . '/../includes/db.php';
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/functions.php';

require_role('admin');

$counts = [
    'lecturers' => $pdo->query("SELECT COUNT(*) FROM users WHERE role='lecturer' AND active=1")->fetchColumn(),
    'students'  => $pdo->query("SELECT COUNT(*) FROM users WHERE role='student' AND active=1")->fetchColumn(),
    'courses'   => $pdo->query('SELECT COUNT(*) FROM courses')->fetchColumn(),
    'enrolled'  => $pdo->query('SELECT COUNT(*) FROM enrollment')->fetchColumn(),
    'released'  => $pdo->query('SELECT COUNT(*) FROM final_grades')->fetchColumn(),
];

$page_title = 'Admin Dashboard';
require __DIR__ . '/../includes/header.php';
require __DIR__ . '/_nav.php';
?>

<main class="page">
  <div class="eyebrow">Administration</div>
  <h1 class="page-title">Admin Dashboard</h1>
  <hr class="gold-bar">
  <p class="page-sub">Manage lecturers, students, courses and enrollment.</p>

  <table class="table mb-32 narrow">
    <tbody>
      <tr><td>Lecturers</td><td class="num"><?= (int)$counts['lecturers'] ?></td></tr>
      <tr><td>Students</td><td class="num"><?= (int)$counts['students'] ?></td></tr>
      <tr><td>Courses</td><td class="num"><?= (int)$counts['courses'] ?></td></tr>
      <tr><td>Enrollments</td><td class="num"><?= (int)$counts['enrolled'] ?></td></tr>
      <tr><td>Released results</td><td class="num"><?= (int)$counts['released'] ?></td></tr>
    </tbody>
  </table>

  <table class="table narrow">
    <thead>
      <tr><th>Quick action</th><th></th></tr>
    </thead>
    <tbody>
      <tr>
        <td>Create lecturer / student accounts</td>
        <td class="num"><a class="btn btn-outline btn-sm" href="users.php">Users</a></td>
      </tr>
      <tr>
        <td>Create a course, assign a lecturer</td>
        <td class="num"><a class="btn btn-outline btn-sm" href="courses.php">Courses</a></td>
      </tr>
      <tr>
        <td>Publish courses so students can enroll</td>
        <td class="num"><a class="btn btn-outline btn-sm" href="courses.php">Publish</a></td>
      </tr>
      <tr>
        <td>Pass/fail overview across all courses</td>
        <td class="num"><a class="btn btn-outline btn-sm" href="results.php">Results</a></td>
      </tr>
    </tbody>
  </table>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
