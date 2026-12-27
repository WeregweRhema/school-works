<?php
/**
 * CATUC CA System — Lecturer: define the graded components of HIS course (F6)
 * CATUC standard set: Attendance 10, Practical 10, Assignment 10, Written CA 10, Final Exam 60
 * Ownership check: course must be assigned to the logged-in lecturer (F15).
 */
require __DIR__ . '/../includes/db.php';
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/functions.php';

require_role('lecturer');

$uid      = (int)$_SESSION['user_id'];
$courseId = (int)($_REQUEST['course'] ?? 0);
$errors   = [];
$success  = '';

// --- ownership: this course must belong to me ---
$course = null;
if ($courseId > 0) {
    $stmt = $pdo->prepare('SELECT * FROM courses WHERE id = ? AND lecturer_id = ?');
    $stmt->execute([$courseId, $uid]);
    $course = $stmt->fetch();
    if (!$course) {
        $courseId = 0;
        $errors[] = 'That course is not assigned to you.';
    }
}

/** Current weight total for a course (used before any insert). */
function weight_total(PDO $pdo, int $courseId): float
{
    $stmt = $pdo->prepare('SELECT COALESCE(SUM(weight_pct), 0) FROM assessments WHERE course_id = ?');
    $stmt->execute([$courseId]);
    return (float)$stmt->fetchColumn();
}

if ($course && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // ---- One-click: the standard CATUC component set ----
    if ($action === 'quick') {
        $defaults = [
            ['Attendance', 10.00, 10, 'attendance'],
            ['Practical',  10.00, 10, 'ca'],
            ['Assignment', 10.00, 10, 'ca'],
            ['Written CA', 10.00, 10, 'ca'],
            ['Final Exam', 60.00, 60, 'exam'],
        ];
        $stmt = $pdo->prepare('SELECT name FROM assessments WHERE course_id = ?');
        $stmt->execute([$courseId]);
        $existing = array_map('strtolower', array_column($stmt->fetchAll(), 'name'));

        $added = 0;
        foreach ($defaults as [$name, $max, $weight, $kind]) {
            if (in_array(strtolower($name), $existing, true)) {
                continue;   // never duplicate, never overwrite entered marks
            }
            $ins = $pdo->prepare(
                'INSERT INTO assessments (course_id, name, weight_pct, max_marks, kind, sort_order)
                 VALUES (?, ?, ?, ?, ?, ?)'
            );
            $ins->execute([$courseId, $name, $weight, $max, $kind, $added + 1]);
            $added++;
        }
        $success = $added
            ? "Added {$added} component(s). Attendance 10 + Practical 10 + Assignment 10 + Written CA 10 + Final Exam 60 = 100%."
            : 'The standard components already exist.';
    }

    // ---- Manual add ----
    if ($action === 'add') {
        $name   = trim($_POST['name'] ?? '');
        $max    = (float)($_POST['max_marks'] ?? 0);
        $weight = (float)($_POST['weight_pct'] ?? 0);
        $kind   = $_POST['kind'] ?? 'ca';

        if ($name === '')                                   $errors[] = 'Component name is required.';
        if ($max <= 0)                                      $errors[] = 'Max marks must be greater than 0.';
        if ($weight <= 0 || $weight > 100)                  $errors[] = 'Weight must be between 1 and 100 percent.';
        if (!in_array($kind, ['attendance', 'ca', 'exam'], true)) {
            $kind = 'ca';   // silent fallback — never let a bad value through
        }

        $total = weight_total($pdo, $courseId);
        if (!$errors && ($total + $weight) > 100.001) {
            $errors[] = 'Weights would exceed 100% (currently ' . $total + 0 . '% — this one is ' . $weight . '%).';
        }

        if (!$errors) {
            $stmt = $pdo->prepare('SELECT id FROM assessments WHERE course_id = ? AND LOWER(name) = LOWER(?)');
            $stmt->execute([$courseId, $name]);
            if ($stmt->fetch()) {
                $errors[] = "A component called \"{$name}\" already exists in this course.";
            }
        }

        if (!$errors) {
            $stmt = $pdo->prepare(
                'INSERT INTO assessments (course_id, name, weight_pct, max_marks, kind, sort_order)
                 VALUES (?, ?, ?, ?, ?, (SELECT COALESCE(MAX(sort_order),0)+1 FROM assessments WHERE course_id = ?))'
            );
            $stmt->execute([$courseId, $name, $weight, $max, $kind, $courseId]);
            $success = "Component \"{$name}\" added.";
        }
    }

    // ---- Delete (cascades to its scores — stated in the UI) ----
    if ($action === 'delete') {
        $assId = (int)($_POST['assessment_id'] ?? 0);
        $stmt = $pdo->prepare(
            'DELETE a FROM assessments a WHERE a.id = ? AND a.course_id = ?'
        );
        $stmt->execute([$assId, $courseId]);
        $success = $stmt->rowCount()
            ? 'Component and its entered marks deleted.'
            : 'Component not found.';
    }
}

$myCourses = $pdo->prepare('SELECT id, code, title FROM courses WHERE lecturer_id = ? ORDER BY code');
$myCourses->execute([$uid]);
$myCourses = $myCourses->fetchAll();

$assessments = [];
$weightNow   = 0;
if ($course) {
    $stmt = $pdo->prepare('SELECT * FROM assessments WHERE course_id = ? ORDER BY sort_order, id');
    $stmt->execute([$courseId]);
    $assessments = $stmt->fetchAll();
    $weightNow = weight_total($pdo, $courseId);
}

$page_title = 'Assessments';
require __DIR__ . '/../includes/header.php';
require __DIR__ . '/_nav.php';
?>

<main class="page">
  <div class="eyebrow">Teaching</div>
  <h1 class="page-title">Assessment Components</h1>
  <hr class="gold-bar">
  <p class="page-sub">Define what your course is marked on. Weights must reach 100%.</p>

  <?php if ($success): ?>
    <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
  <?php endif; ?>
  <?php if ($errors): ?>
    <div class="alert alert-error"><?= htmlspecialchars(implode(' ', $errors)) ?></div>
  <?php endif; ?>

  <?php if (!$course): ?>
    <h2 class="h3">Choose a course</h2>
    <?php if (!$myCourses): ?>
      <div class="empty">No courses assigned to you yet.</div>
    <?php else: ?>
      <table class="table">
        <thead><tr><th>Code</th><th>Title</th><th></th></tr></thead>
        <tbody>
          <?php foreach ($myCourses as $c): ?>
          <tr>
            <td><?= htmlspecialchars($c['code']) ?></td>
            <td><?= htmlspecialchars($c['title']) ?></td>
            <td class="num"><a class="btn btn-outline btn-sm" href="assessments.php?course=<?= $c['id'] ?>">Select</a></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>

  <?php else: ?>

    <p class="page-sub">
      <strong><?= htmlspecialchars($course['code'] . ' — ' . $course['title']) ?></strong>
      &middot; scheme <?= $course['att_max'] + 0 ?> / <?= $course['ca_max'] + 0 ?> / <?= $course['exam_max'] + 0 ?>
    </p>

    <?php if (!$assessments): ?>
      <div class="alert alert-success">
        <strong>No components defined yet.</strong> Use the standard CATUC set below,
        or add your own.
      </div>
      <form method="post" class="mb-32">
        <input type="hidden" name="course" value="<?= $courseId ?>">
        <input type="hidden" name="action" value="quick">
        <button class="btn btn-primary" type="submit">Add standard CATUC components</button>
        <p class="hint">Attendance /10 · Practical /10 · Assignment /10 · Written CA /10 · Final Exam /60 — weights 10+10+10+10+60 = 100%</p>
      </form>
    <?php else: ?>

      <div class="toolbar">
        <span class="label">Weights total: <?= $weightNow + 0 ?> / 100%</span>
        <?php if ($weightNow < 100): ?>
          <span class="alert alert-error alert-inline">Not yet 100% — grades cannot calculate until it is.</span>
        <?php endif; ?>
      </div>

      <table class="table mb-32">
        <thead>
          <tr>
            <th>#</th>
            <th>Component</th>
            <th>Counts toward</th>
            <th class="num">Max marks</th>
            <th class="num">Weight %</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($assessments as $i => $a): ?>
          <tr>
            <td class="num"><?= $i + 1 ?></td>
            <td><?= htmlspecialchars($a['name']) ?></td>
            <td><?= htmlspecialchars($a['kind'] === 'attendance' ? 'Attendance /10' : ($a['kind'] === 'exam' ? 'Exam /60' : 'CA /30')) ?></td>
            <td class="num"><?= $a['max_marks'] + 0 ?></td>
            <td class="num"><?= $a['weight_pct'] + 0 ?></td>
            <td class="num">
              <form method="post" class="inline-form">
                <input type="hidden" name="course" value="<?= $courseId ?>">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="assessment_id" value="<?= $a['id'] ?>">
                <button class="btn btn-danger btn-sm" type="submit">Delete</button>
              </form>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      <p class="hint">Deleting a component also deletes marks already entered for it.</p>

    <?php endif; ?>

    <h2 class="h3">Add a component</h2>
    <form method="post" autocomplete="off">
      <input type="hidden" name="course" value="<?= $courseId ?>">
      <input type="hidden" name="action" value="add">
      <div class="form-row">
        <div class="field grow">
          <label class="label" for="name">Name</label>
          <input class="input" type="text" id="name" name="name" placeholder="e.g. Quiz 2"
                 value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
        </div>
        <div class="field">
          <label class="label" for="kind">Counts toward</label>
          <select class="select" id="kind" name="kind">
            <option value="ca" <?= ($_POST['kind'] ?? 'ca') === 'ca' ? 'selected' : '' ?>>CA /30</option>
            <option value="attendance" <?= ($_POST['kind'] ?? '') === 'attendance' ? 'selected' : '' ?>>Attendance /10</option>
            <option value="exam" <?= ($_POST['kind'] ?? '') === 'exam' ? 'selected' : '' ?>>Exam /60</option>
          </select>
        </div>
        <div class="field">
          <label class="label" for="max_marks">Max marks</label>
          <input class="input" type="number" id="max_marks" name="max_marks" min="1" step="0.5"
                 value="<?= htmlspecialchars($_POST['max_marks'] ?? '10') ?>" required>
        </div>
        <div class="field">
          <label class="label" for="weight_pct">Weight %</label>
          <input class="input" type="number" id="weight_pct" name="weight_pct" min="1" max="100"
                 value="<?= htmlspecialchars($_POST['weight_pct'] ?? '10') ?>" required>
        </div>
        <button class="btn btn-primary" type="submit">Add</button>
      </div>
    </form>

    <p class="hint mt-20">
      <a href="scores.php?course=<?= $courseId ?>">Enter marks for this course →</a>
    </p>

  <?php endif; ?>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
