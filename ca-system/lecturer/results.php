<?php
/**
 * CATUC CA System — Lecturer: compiled results for HIS course (F9, basic F11)
 * The table is always live-derived; "Release" snapshots it into final_grades
 * so students see an official result (F14). Ownership checked (F15).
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

// --- release / withdraw ---
if ($course && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'release') {
        $res = release_course_grades($pdo, $course);
        if (!$res['weights_ok']) {
            $errors[] = 'Marks do not total 100 yet — fix the components before releasing.';
        } elseif ($res['compiled'] === 0) {
            $errors[] = 'No student has all marks entered yet — nothing to release.';
        } else {
            $success = "Results released — {$res['compiled']} compiled"
                     . ($res['skipped'] ? ", {$res['skipped']} skipped (marks incomplete)" : '')
                     . '.';
        }
    }

    if ($action === 'withdraw') {
        $n = withdraw_course_grades($pdo, $courseId);
        $success = $n
            ? "Release withdrawn — {$n} student result(s) no longer shown to students."
            : 'No released results found for this course.';
    }
}

$myCourses = $pdo->prepare('SELECT id, code, title FROM courses WHERE lecturer_id = ? ORDER BY code');
$myCourses->execute([$uid]);
$myCourses = $myCourses->fetchAll();

// --- data for display ---
$structure = null;
$rows      = [];
$released  = [];
$stats     = ['students' => 0, 'complete' => 0, 'passed' => 0, 'below' => 0];
$belowList = [];
$drift     = false;

if ($course) {
    $structure = course_structure($pdo, $courseId);
    $rows      = course_results($pdo, $course);
    $released  = released_grades($pdo, $courseId);

    foreach ($rows as $r) {
        $stats['students']++;
        if (!$r['complete']) {
            continue;
        }
        $stats['complete']++;
        if ($r['pass']) {
            $stats['passed']++;
        } else {
            $stats['below']++;
            $belowList[] = $r;
        }
        // released snapshot out of step with live marks?
        if (isset($released[$r['id']])) {
            if (abs((float)$released[$r['id']]['final_score'] - $r['totals']['percent']) > 0.01) {
                $drift = true;
            }
        }
        // became complete (or newly enrolled) AFTER release — snapshot misses them
        if ($released && $r['complete'] && !isset($released[$r['id']])) {
            $drift = true;
        }
    }
    // released but no longer complete → also stale
    foreach ($released as $sid => $snap) {
        foreach ($rows as $r) {
            if ($r['id'] === (int)$sid && !$r['complete']) {
                $drift = true;
            }
        }
    }
}

$isOk = $structure !== null && $structure['weights_ok'];

$page_title = 'Results';
require __DIR__ . '/../includes/header.php';
require __DIR__ . '/_nav.php';
?>

<main class="page">
  <div class="eyebrow">Teaching</div>
  <h1 class="page-title">Course Results</h1>
  <hr class="gold-bar">
  <p class="page-sub">Attendance /10 · CA /30 · Exam /60 = Total /100. Release when every mark is in.</p>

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
            <td class="num"><a class="btn btn-outline btn-sm" href="results.php?course=<?= $c['id'] ?>">Select</a></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>

  <?php else: ?>

    <p class="page-sub">
      <strong><?= htmlspecialchars($course['code'] . ' — ' . $course['title']) ?></strong>
      &middot; pass mark <?= $course['pass_mark'] + 0 ?>%
      &middot; scheme <?= $course['att_max'] + 0 ?> / <?= $course['ca_max'] + 0 ?> / <?= $course['exam_max'] + 0 ?>
    </p>

    <?php if ($released): ?>
      <div class="alert alert-success">
        Released <?= htmlspecialchars(date('d M Y', strtotime(reset($released)['graded_at'] ?: 'now'))) ?>
        — <?= count($released) ?> student result(s) visible to students.
        <?php if ($drift): ?>
          <strong>Marks changed since release — press Recompile.</strong>
        <?php endif; ?>
      </div>
    <?php endif; ?>

    <?php if (!$isOk): ?>
      <div class="alert alert-error">
        Marks total <?= $structure['weight_total'] + 0 ?> of 100 — totals and release are
        blocked until the components add up.
        <a href="assessments.php?course=<?= $courseId ?>">Fix components</a>
      </div>
    <?php endif; ?>

    <table class="table mb-32 narrow">
      <tbody>
        <tr><td>Students enrolled</td><td class="num"><?= $stats['students'] ?></td></tr>
        <tr><td>All marks entered</td><td class="num"><?= $stats['complete'] ?></td></tr>
        <tr><td>At or above pass mark</td><td class="num"><?= $stats['passed'] ?></td></tr>
        <tr><td><strong>Below pass mark</strong></td><td class="num"><strong><?= $stats['below'] ?></strong></td></tr>
      </tbody>
    </table>

    <?php if ($belowList): ?>
      <div class="alert alert-error">
        Below pass mark:
        <?php foreach ($belowList as $i => $b): ?><?= $i ? ', ' : '' ?>
          <?= htmlspecialchars($b['matricule']) ?> (<?= number_format($b['totals']['total'], 2) ?>)
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <?php if (!$rows): ?>
      <div class="empty">No students enrolled yet — students must enroll first.</div>
    <?php else: ?>
      <table class="table mb-32">
        <thead>
          <tr>
            <th>#</th>
            <th>Matricule</th>
            <th>Name</th>
            <th class="num">Att / <?= $course['att_max'] + 0 ?></th>
            <th class="num">CA / <?= $course['ca_max'] + 0 ?></th>
            <th class="num">Exam / <?= $course['exam_max'] + 0 ?></th>
            <th class="num">Total / 100</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($rows as $i => $r): $t = $r['totals']; ?>
          <tr<?= ($isOk && $r['complete'] && !$r['pass']) ? ' class="row-fail"' : '' ?>>
            <td class="num"><?= $i + 1 ?></td>
            <td><?= htmlspecialchars($r['matricule']) ?></td>
            <td><?= htmlspecialchars($r['name']) ?></td>
            <td class="num"><?= $isOk ? number_format($t['attendance'], 2) : '—' ?></td>
            <td class="num"><?= $isOk ? number_format($t['ca'], 2) : '—' ?></td>
            <td class="num"><?= $isOk ? number_format($t['exam'], 2) : '—' ?></td>
            <td class="num"><strong><?= $isOk ? number_format($t['total'], 2) : '—' ?></strong></td>
            <td>
              <?php if (!$isOk): ?>
                <span class="muted">—</span>
              <?php elseif (!$r['complete']): ?>
                <span class="muted"><?= $t['entered'] ?>/<?= $t['components'] ?> marks</span>
              <?php else: ?>
                <span class="status <?= $r['pass'] ? 'status-pass' : 'status-fail' ?>">
                  <?= $r['pass'] ? 'Pass' : 'Fail' ?>
                </span>
              <?php endif; ?>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>

      <div class="toolbar">
        <?php if ($released): ?>
          <form method="post" class="inline-form">
            <input type="hidden" name="course" value="<?= $courseId ?>">
            <input type="hidden" name="action" value="release">
            <button class="btn btn-primary" type="submit">Recompile</button>
          </form>
          <form method="post" class="inline-form">
            <input type="hidden" name="course" value="<?= $courseId ?>">
            <input type="hidden" name="action" value="withdraw">
            <button class="btn btn-outline" type="submit">Withdraw release</button>
          </form>
        <?php else: ?>
          <form method="post" class="inline-form">
            <input type="hidden" name="course" value="<?= $courseId ?>">
            <input type="hidden" name="action" value="release">
            <button class="btn btn-primary" type="submit">Release results</button>
          </form>
        <?php endif; ?>
        <a class="btn btn-outline" href="scores.php?course=<?= $courseId ?>">Enter scores</a>
        <a class="btn btn-outline" href="export.php?course=<?= $courseId ?>">Download CSV</a>
      </div>

      <p class="hint">
        Release snapshots the current totals so students see an official result —
        after changing any mark, press <strong>Recompile</strong>.
        Students with incomplete marks are skipped. Grade letters (A/B/C/D/F)
        appear once the school confirms the bands.
      </p>
    <?php endif; ?>

  <?php endif; ?>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
