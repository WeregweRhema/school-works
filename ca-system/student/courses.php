<?php
/**
 * CATUC CA System — Student: browse published courses, self-enroll / withdraw (F3 v1.1)
 * A student can only ever act on THEIR OWN enrollment — the id comes from the session.
 */
require __DIR__ . '/../includes/db.php';
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/functions.php';

require_role('student');

$errors  = [];
$success = '';

// Whose enrollment are we managing? Looked up from the session — never from the form.
$stmt = $pdo->prepare('SELECT id FROM students WHERE user_id = ?');
$stmt->execute([$_SESSION['user_id']]);
$me = $stmt->fetch();

if (!$me) {
    $page_title = 'Available Courses';
    require __DIR__ . '/../includes/header.php';
    require __DIR__ . '/_nav.php';
    echo '<main class="page"><div class="alert alert-error">Your student profile is missing. Contact the administrator.</div></main>';
    require __DIR__ . '/../includes/footer.php';
    exit;
}
$myId = (int)$me['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action   = $_POST['action'] ?? '';
    $courseId = (int)($_POST['course_id'] ?? 0);

    if ($courseId <= 0) {
        $errors[] = 'Choose a course first.';
    } elseif ($action === 'enroll') {
        // Only published courses may be joined (F3: admin makes courses available)
        $stmt = $pdo->prepare('SELECT id FROM courses WHERE id = ? AND available = 1');
        $stmt->execute([$courseId]);
        if (!$stmt->fetch()) {
            $errors[] = 'That course is not available for enrollment.';
        } else {
            try {
                $pdo->prepare('INSERT INTO enrollment (student_id, course_id) VALUES (?, ?)')
                    ->execute([$myId, $courseId]);
                $success = 'Enrolled successfully.';
            } catch (PDOException $e) {
                $errors[] = ($e->errorInfo[1] ?? 0) == 1062
                    ? 'You are already enrolled in that course.'
                    : 'Could not enroll. Try again.';
            }
        }
    } elseif ($action === 'withdraw') {
        $stmt = $pdo->prepare('DELETE FROM enrollment WHERE student_id = ? AND course_id = ?');
        $stmt->execute([$myId, $courseId]);
        // never leave a released result behind for a course I left
        $pdo->prepare('DELETE FROM final_grades WHERE student_id = ? AND course_id = ?')
            ->execute([$myId, $courseId]);
        $success = $stmt->rowCount() ? 'Withdrawn from the course.' : 'You were not enrolled in that course.';
    }
}

// Courses that are published, PLUS anything I am already enrolled in (even if unpublished since)
$courses = $pdo->prepare(
    'SELECT * FROM (
        SELECT c.*,
               (SELECT COUNT(*) FROM enrollment e WHERE e.course_id = c.id AND e.student_id = ?) AS mine,
               (SELECT COUNT(*) FROM enrollment e WHERE e.course_id = c.id) AS total
          FROM courses c
      ) t
      WHERE t.available = 1 OR t.mine > 0
      ORDER BY t.code'
);
$courses->execute([$myId]);
$courses = $courses->fetchAll();

$page_title = 'Available Courses';
require __DIR__ . '/../includes/header.php';
require __DIR__ . '/_nav.php';
?>

<main class="page">
  <div class="eyebrow">My Enrollment</div>
  <h1 class="page-title">Available Courses</h1>
  <hr class="gold-bar">
  <p class="page-sub">Choose the courses you are taking this semester. Withdraw anytime before the term ends.</p>

  <?php if ($success): ?>
    <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
  <?php endif; ?>
  <?php if ($errors): ?>
    <div class="alert alert-error"><?= htmlspecialchars(implode(' ', $errors)) ?></div>
  <?php endif; ?>

  <?php if (!$courses): ?>
    <div class="empty">No courses are available yet — check back when the administrator publishes them.</div>
  <?php else: ?>
    <table class="table">
      <thead>
        <tr>
          <th>Code</th>
          <th>Title</th>
          <th class="num">Enrolled</th>
          <th>Status</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($courses as $c): ?>
        <tr>
          <td><?= htmlspecialchars($c['code']) ?></td>
          <td><?= htmlspecialchars($c['title']) ?></td>
          <td class="num"><?= (int)$c['total'] ?></td>
          <td><?= $c['mine'] ? 'My course' : ($c['available'] ? 'Open' : 'Closed') ?></td>
          <td class="num">
            <?php if ($c['mine']): ?>
              <form method="post" class="inline-form">
                <input type="hidden" name="action" value="withdraw">
                <input type="hidden" name="course_id" value="<?= $c['id'] ?>">
                <button class="btn btn-danger btn-sm" type="submit">Withdraw</button>
              </form>
            <?php elseif ($c['available']): ?>
              <form method="post" class="inline-form">
                <input type="hidden" name="action" value="enroll">
                <input type="hidden" name="course_id" value="<?= $c['id'] ?>">
                <button class="btn btn-primary btn-sm" type="submit">Enroll</button>
              </form>
            <?php else: ?>
              <span class="muted">—</span>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
