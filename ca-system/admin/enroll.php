<?php
/**
 * CATUC CA System — Admin: enroll students into courses (F3)
 * Pick a course → see who's enrolled → add/remove students.
 */
require __DIR__ . '/../includes/db.php';
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/functions.php';

require_role('admin');

$errors  = [];
$success = '';

$courseId = (int)($_REQUEST['course'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $courseId = (int)($_POST['course'] ?? 0);

    if ($courseId <= 0) {
        $errors[] = 'Choose a course first.';
    } elseif ($action === 'enroll') {
        $studentId = (int)($_POST['student_id'] ?? 0);
        if ($studentId <= 0) {
            $errors[] = 'Choose a student to enroll.';
        } else {
            try {
                $pdo->prepare(
                    'INSERT INTO enrollment (student_id, course_id) VALUES (?, ?)'
                )->execute([$studentId, $courseId]);
                $success = 'Student enrolled.';
            } catch (PDOException $e) {
                $errors[] = ($e->errorInfo[1] ?? 0) == 1062
                    ? 'That student is already enrolled in this course.'
                    : 'Could not enroll the student. Try again.';
            }
        }
    } elseif ($action === 'remove') {
        $studentId = (int)($_POST['student_id'] ?? 0);
        $stmt = $pdo->prepare(
            'DELETE FROM enrollment WHERE student_id = ? AND course_id = ?'
        );
        $stmt->execute([$studentId, $courseId]);
        $success = $stmt->rowCount() ? 'Student removed from the course.' : 'Nothing to remove.';
    }
}

$courses = $pdo->query(
    'SELECT c.id, c.code, c.title FROM courses c ORDER BY c.code'
)->fetchAll();

$enrolled  = [];
$available = [];
$course    = null;

if ($courseId > 0) {
    $stmt = $pdo->prepare(
        'SELECT c.* FROM courses c WHERE c.id = ?'
    );
    $stmt->execute([$courseId]);
    $course = $stmt->fetch();

    if ($course) {
        $stmt = $pdo->prepare(
            'SELECT s.id, u.matricule, u.name
               FROM enrollment e
               JOIN students s ON s.id = e.student_id
               JOIN users u     ON u.id = s.user_id
              WHERE e.course_id = ?
              ORDER BY u.name'
        );
        $stmt->execute([$courseId]);
        $enrolled = $stmt->fetchAll();

        $stmt = $pdo->prepare(
            'SELECT s.id, u.matricule, u.name
               FROM students s
               JOIN users u ON u.id = s.user_id
              WHERE u.active = 1
                AND s.id NOT IN (SELECT student_id FROM enrollment WHERE course_id = ?)
              ORDER BY u.name'
        );
        $stmt->execute([$courseId]);
        $available = $stmt->fetchAll();
    } else {
        $courseId = 0;
        $errors[] = 'That course no longer exists.';
    }
}

$page_title = 'Enrollment';
require __DIR__ . '/../includes/header.php';
require __DIR__ . '/_nav.php';
?>

<main class="page">
  <div class="eyebrow">Administration</div>
  <h1 class="page-title">Enrollment</h1>
  <hr class="gold-bar">
  <p class="page-sub">Enroll students into courses. One course at a time.</p>

  <?php if ($success): ?>
    <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
  <?php endif; ?>
  <?php if ($errors): ?>
    <div class="alert alert-error"><?= htmlspecialchars(implode(' ', $errors)) ?></div>
  <?php endif; ?>

  <?php if (!$courses): ?>
    <div class="empty">
      No courses yet — <a href="courses.php">create a course</a> first, then come back.
    </div>
  <?php else: ?>

    <div class="toolbar">
      <form method="get">
        <label class="label" for="course">Course</label>
        <select class="select" id="course" name="course" onchange="this.form.submit()">
          <option value="">— choose a course —</option>
          <?php foreach ($courses as $c): ?>
            <option value="<?= $c['id'] ?>" <?= $courseId === (int)$c['id'] ? 'selected' : '' ?>>
              <?= htmlspecialchars($c['code'] . ' — ' . $c['title']) ?>
            </option>
          <?php endforeach; ?>
        </select>
        <noscript><button class="btn btn-outline" type="submit">Load</button></noscript>
      </form>
    </div>

    <?php if ($course): ?>

      <h2 class="h3">
        Enrolled students (<?= count($enrolled) ?>)
      </h2>

      <?php if (!$enrolled): ?>
        <div class="empty mb-24">
          No students enrolled yet — add some on the right.
        </div>
      <?php else: ?>
        <table class="table mb-32">
          <thead>
            <tr>
              <th>Matricule</th>
              <th>Name</th>
              <th></th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($enrolled as $s): ?>
            <tr>
              <td><?= htmlspecialchars($s['matricule']) ?></td>
              <td><?= htmlspecialchars($s['name']) ?></td>
              <td class="num">
                <form method="post" class="inline-form">
                  <input type="hidden" name="action" value="remove">
                  <input type="hidden" name="course" value="<?= $courseId ?>">
                  <input type="hidden" name="student_id" value="<?= $s['id'] ?>">
                  <button class="btn btn-danger btn-sm" type="submit">Remove</button>
                </form>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php endif; ?>

      <h2 class="h3">Add students</h2>

      <?php if (!$available): ?>
        <div class="empty">Every student in the system is already enrolled here.</div>
      <?php else: ?>
        <form method="post">
          <input type="hidden" name="action" value="enroll">
          <input type="hidden" name="course" value="<?= $courseId ?>">
          <div class="toolbar">
            <select class="select w-320" name="student_id" required>
              <option value="">— choose a student —</option>
              <?php foreach ($available as $s): ?>
                <option value="<?= $s['id'] ?>">
                  <?= htmlspecialchars($s['matricule'] . ' — ' . $s['name']) ?>
                </option>
              <?php endforeach; ?>
            </select>
            <button class="btn btn-primary" type="submit">Enroll</button>
          </div>
        </form>
      <?php endif; ?>

    <?php endif; ?>
  <?php endif; ?>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
