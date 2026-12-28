<?php
/**
 * CATUC CA System — Lecturer dashboard (F3 v1.1: assigned courses + enrolled students)
 * A lecturer sees ONLY courses assigned to him.
 */
require __DIR__ . '/../includes/db.php';
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/functions.php';

require_role('lecturer');

$uid = (int)$_SESSION['user_id'];

$stmt = $pdo->prepare(
    'SELECT c.*,
            (SELECT COUNT(*) FROM enrollment e WHERE e.course_id = c.id) AS students
       FROM courses c
      WHERE c.lecturer_id = ?
      ORDER BY c.code'
);
$stmt->execute([$uid]);
$courses = $stmt->fetchAll();

$totalStudents = 0;
foreach ($courses as $c) {
    $totalStudents += (int)$c['students'];
}

$page_title = 'Lecturer Dashboard';
require __DIR__ . '/../includes/header.php';
require __DIR__ . '/_nav.php';
?>

<main class="page">
  <div class="eyebrow">Teaching</div>
  <h1 class="page-title">Lecturer Dashboard</h1>
  <hr class="gold-bar">
  <p class="page-sub">Courses assigned to you and the students enrolled in them.</p>

  <table class="table mb-32 narrow">
    <tbody>
      <tr><td>My courses</td><td class="num"><?= count($courses) ?></td></tr>
      <tr><td>Students in my courses</td><td class="num"><?= $totalStudents ?></td></tr>
    </tbody>
  </table>

  <h2 class="h3">My courses</h2>

  <?php if (!$courses): ?>
    <div class="empty">
      No courses assigned to you yet — the administrator assigns courses after
      students have enrolled.
    </div>
  <?php else: ?>
    <table class="table">
      <thead>
        <tr>
          <th>Code</th>
          <th>Title</th>
          <th class="num">Att / CA / Exam</th>
          <th class="num">Students</th>
          <th>Status</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($courses as $c): ?>
        <tr>
          <td><?= htmlspecialchars($c['code']) ?></td>
          <td><?= htmlspecialchars($c['title']) ?></td>
          <td class="num"><?= $c['att_max'] + 0 ?> / <?= $c['ca_max'] + 0 ?> / <?= $c['exam_max'] + 0 ?></td>
          <td class="num"><?= (int)$c['students'] ?></td>
          <td><?= $c['available'] ? 'Available' : 'Draft' ?></td>
          <td class="num">
            <a class="btn btn-primary btn-sm" href="scores.php?course=<?= $c['id'] ?>">Enter scores</a>
            <a class="btn btn-outline btn-sm" href="results.php?course=<?= $c['id'] ?>">Results</a>
            <a class="btn btn-outline btn-sm" href="students.php?course=<?= $c['id'] ?>">View students</a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
