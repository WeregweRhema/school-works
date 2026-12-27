<?php
/**
 * CATUC CA System — Lecturer: roster of students enrolled in ONE of his courses.
 * Ownership check: the course must be assigned to the logged-in lecturer (F15).
 */
require __DIR__ . '/../includes/db.php';
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/functions.php';

require_role('lecturer');

$uid      = (int)$_SESSION['user_id'];
$courseId = (int)($_GET['course'] ?? 0);

$course  = null;
$students = [];

if ($courseId > 0) {
    $stmt = $pdo->prepare('SELECT * FROM courses WHERE id = ? AND lecturer_id = ?');
    $stmt->execute([$courseId, $uid]);
    $course = $stmt->fetch();   // null if not his → shown as not found, never another lecturer's data

    if ($course) {
        $stmt = $pdo->prepare(
            'SELECT u.matricule, u.name, e.enrolled_at
               FROM enrollment e
               JOIN students s ON s.id = e.student_id
               JOIN users u     ON u.id = s.user_id
              WHERE e.course_id = ?
              ORDER BY u.name'
        );
        $stmt->execute([$courseId]);
        $students = $stmt->fetchAll();
    }
}

$page_title = 'Course Roster';
require __DIR__ . '/../includes/header.php';
require __DIR__ . '/_nav.php';
?>

<main class="page">
  <div class="eyebrow">Teaching</div>
  <h1 class="page-title">Course Roster</h1>
  <hr class="gold-bar">
  <p class="page-sub">Students enrolled in your course.</p>

  <?php if ($courseId <= 0 || !$course): ?>
    <div class="empty">
      Choose a course from the <a href="index.php">dashboard</a> — or that course
      is not assigned to you.
    </div>
  <?php else: ?>
    <p class="page-sub">
      <strong><?= htmlspecialchars($course['code'] . ' — ' . $course['title']) ?></strong>
      &middot; <?= (int)count($students) ?> student(s)
      &middot; marks scheme <?= $course['att_max'] + 0 ?> / <?= $course['ca_max'] + 0 ?> / <?= $course['exam_max'] + 0 ?>
    </p>

    <?php if (!$students): ?>
      <div class="empty">No students enrolled in this course yet.</div>
    <?php else: ?>
      <table class="table">
        <thead>
          <tr>
            <th>#</th>
            <th>Matricule</th>
            <th>Name</th>
            <th>Enrolled</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($students as $i => $s): ?>
          <tr>
            <td class="num"><?= $i + 1 ?></td>
            <td><?= htmlspecialchars($s['matricule']) ?></td>
            <td><?= htmlspecialchars($s['name']) ?></td>
            <td><?= htmlspecialchars(date('d M Y', strtotime($s['enrolled_at']))) ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      <p class="hint">
        <a href="scores.php?course=<?= $course['id'] ?>">Enter marks for this course →</a>
      </p>
    <?php endif; ?>
  <?php endif; ?>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
