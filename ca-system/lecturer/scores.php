<?php
/**
 * CATUC CA System — Lecturer: enter raw marks for HIS course (F7, F16)
 * One assessment at a time. Re-saving = UPDATE (unique key assessment_id+student_id),
 * never a duplicate row. Empty box = leave the existing mark untouched.
 * Ownership check: course must be assigned to the logged-in lecturer (F15).
 */
require __DIR__ . '/../includes/db.php';
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/functions.php';

require_role('lecturer');

$uid      = (int)$_SESSION['user_id'];
$courseId = (int)($_REQUEST['course'] ?? 0);
$assId    = (int)($_REQUEST['assessment'] ?? 0);
$errors   = [];
$success  = '';

// --- ownership ---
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

// --- save marks (transaction: all valid or nothing) ---
if ($course && $_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'save') {
    $assId = (int)($_POST['assessment_id'] ?? 0);

    $stmt = $pdo->prepare('SELECT * FROM assessments WHERE id = ? AND course_id = ?');
    $stmt->execute([$assId, $courseId]);
    $assessment = $stmt->fetch();

    if (!$assessment) {
        $errors[] = 'Choose an assessment first.';
    } else {
        $max    = (float)$assessment['max_marks'];
        $marks  = $_POST['marks'] ?? [];          // student_id => value
        $toSave = [];

        foreach ($marks as $sid => $raw) {
            $sid = (int)$sid;
            $raw = trim((string)$raw);
            if ($raw === '') {
                continue;                          // blank = keep whatever is stored
            }
            if (!is_numeric($raw)) {
                $errors[] = "Marks for student #{$sid}: \"{$raw}\" is not a number.";
                continue;
            }
            $val = (float)$raw;
            if ($val < 0 || $val > $max) {
                $errors[] = "Marks for student #{$sid}: {$val} must be between 0 and {$max}.";
                continue;
            }
            $toSave[$sid] = $val;
        }

        if (!$errors && !$toSave) {
            $errors[] = 'Enter at least one mark, or leave the page without saving.';
        }

        if (!$errors) {
            try {
                $pdo->beginTransaction();
                $ins = $pdo->prepare(
                    'INSERT INTO scores (assessment_id, student_id, marks, entered_by)
                     VALUES (?, ?, ?, ?)
                     ON DUPLICATE KEY UPDATE marks = VALUES(marks), entered_by = VALUES(entered_by)'
                );
                foreach ($toSave as $sid => $val) {
                    $ins->execute([$assId, $sid, $val, $uid]);
                }
                $pdo->commit();
                $success = count($toSave) . ' mark(s) saved for "' . $assessment['name'] . '".';
                $assId = (int)$assessment['id'];
            } catch (PDOException $e) {
                $pdo->rollBack();
                $errors[] = 'Could not save the marks. Nothing was changed — try again.';
            }
        }
    }
}

// --- data for display ---
$myCourses = $pdo->prepare('SELECT id, code, title FROM courses WHERE lecturer_id = ? ORDER BY code');
$myCourses->execute([$uid]);
$myCourses = $myCourses->fetchAll();

$assessments = [];
if ($course) {
    $stmt = $pdo->prepare('SELECT * FROM assessments WHERE course_id = ? ORDER BY sort_order, id');
    $stmt->execute([$courseId]);
    $assessments = $stmt->fetchAll();

    // default to the first component if none chosen yet
    if ($assId <= 0 && $assessments) {
        $assId = (int)$assessments[0]['id'];
    }
}

$assessment = null;
$students   = [];
$stored     = [];

if ($course && $assId > 0) {
    foreach ($assessments as $a) {
        if ((int)$a['id'] === $assId) {
            $assessment = $a;
            break;
        }
    }
    if ($assessment) {
        $stmt = $pdo->prepare(
            'SELECT s.id, u.matricule, u.name
               FROM enrollment e
               JOIN students s ON s.id = e.student_id
               JOIN users u     ON u.id = s.user_id
              WHERE e.course_id = ?
              ORDER BY u.name'
        );
        $stmt->execute([$courseId]);
        $students = $stmt->fetchAll();

        $stmt = $pdo->prepare('SELECT student_id, marks FROM scores WHERE assessment_id = ?');
        $stmt->execute([$assId]);
        foreach ($stmt->fetchAll() as $row) {
            $stored[(int)$row['student_id']] = $row['marks'] + 0;
        }
    }
}

$entered = 0;
foreach ($students as $s) {
    if (array_key_exists((int)$s['id'], $stored)) {
        $entered++;
    }
}

// Running totals — derived live from raw marks (Iteration 2, spec F8)
$structure = course_structure($pdo, $courseId);
$totals    = [];
foreach ($students as $s) {
    $totals[(int)$s['id']] = calculate_CA($pdo, $courseId, (int)$s['id']);
}

$page_title = 'Enter Scores';
require __DIR__ . '/../includes/header.php';
require __DIR__ . '/_nav.php';
?>

<main class="page">
  <div class="eyebrow">Teaching</div>
  <h1 class="page-title">Enter Scores</h1>
  <hr class="gold-bar">
  <p class="page-sub">Raw marks only — the system calculates CA totals and grades later.</p>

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
            <td class="num"><a class="btn btn-outline btn-sm" href="scores.php?course=<?= $c['id'] ?>">Select</a></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>

  <?php elseif (!$assessments): ?>
    <div class="empty">
      No assessment components yet —
      <a href="assessments.php?course=<?= $courseId ?>">define them first</a>
      (standard CATUC set: Attendance, Practical, Assignment, Written CA, Final Exam).
    </div>

  <?php else: ?>

    <div class="toolbar">
      <form method="get">
        <input type="hidden" name="course" value="<?= $courseId ?>">
        <label class="label" for="assessment">Assessment</label>
        <select class="select" id="assessment" name="assessment" onchange="this.form.submit()">
          <?php foreach ($assessments as $a): ?>
            <option value="<?= $a['id'] ?>" <?= $assId === (int)$a['id'] ? 'selected' : '' ?>>
              <?= htmlspecialchars($a['name']) ?> (max <?= $a['max_marks'] + 0 ?>, worth <?= $a['weight_pct'] + 0 ?> of 100)
            </option>
          <?php endforeach; ?>
        </select>
        <noscript><button class="btn btn-outline" type="submit">Load</button></noscript>
      </form>
      <span class="label">
        <?= htmlspecialchars($course['code'] . ' — ' . $course['title']) ?>
        &middot; <?= $entered ?>/<?= count($students) ?> entered
      </span>
      <a class="btn btn-outline" href="assessments.php?course=<?= $courseId ?>">Components</a>
    </div>

    <?php if ($assessment && !$structure['weights_ok']): ?>
      <div class="alert alert-error">
        Total marks: <?= $structure['weight_total'] + 0 ?> — must total 100 before
        totals count. <a href="assessments.php?course=<?= $courseId ?>">Fix components</a>
      </div>
    <?php endif; ?>

    <?php if ($assessment && !$students): ?>
      <div class="empty">No students enrolled yet — students must enroll first.</div>
    <?php elseif ($assessment): ?>

      <form method="post">
        <input type="hidden" name="action" value="save">
        <input type="hidden" name="course" value="<?= $courseId ?>">
        <input type="hidden" name="assessment_id" value="<?= $assessment['id'] ?>">

        <table class="table mb-32">
          <thead>
            <tr>
              <th>Matricule</th>
              <th>Name</th>
              <th class="num">Marks / <?= $assessment['max_marks'] + 0 ?></th>
              <th class="num">Total / 100</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($students as $s): $sid = (int)$s['id']; $t = $totals[$sid]; ?>
            <tr>
              <td><?= htmlspecialchars($s['matricule']) ?></td>
              <td><?= htmlspecialchars($s['name']) ?></td>
              <td class="num">
                <input class="input mark-input" type="number" step="0.01" min="0" max="<?= $assessment['max_marks'] + 0 ?>"
                       name="marks[<?= $sid ?>]"
                       value="<?= isset($stored[$sid]) ? htmlspecialchars($stored[$sid]) : '' ?>"
                       placeholder="—">
              </td>
              <td class="num">
                <strong><?= $t['weights_ok'] ? number_format($t['total'], 2) : '—' ?></strong>
                <span class="muted">(<?= $t['entered'] ?>/<?= $t['components'] ?>)</span>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>

        <button class="btn btn-primary" type="submit">Save scores</button>
        <p class="hint">
          The Total column recalculates the moment you save — it is derived from
          <em>all</em> components, not just this one. Leave a box empty to keep its
          current mark; re-saving updates the old value, never duplicates it.
        </p>
      </form>

    <?php endif; ?>
  <?php endif; ?>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
