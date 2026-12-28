<?php
/**
 * CATUC CA System — Student: my results (F8, F9)
 * Totals are DERIVED live from raw marks via calculate_CA() — never stored,
 * so any correction a lecturer makes appears here immediately.
 */
require __DIR__ . '/../includes/db.php';
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/functions.php';

require_role('student');

// my student id from the session (never from the form)
$stmt = $pdo->prepare('SELECT id FROM students WHERE user_id = ?');
$stmt->execute([$_SESSION['user_id']]);
$me = $stmt->fetch();

$results = [];
$note    = '';

if ($me) {
    $stmt = $pdo->prepare(
        'SELECT c.id, c.code, c.title, c.pass_mark,
                u.name AS lecturer_name
           FROM enrollment e
           JOIN courses c ON c.id = e.course_id
           JOIN users u    ON u.id = c.lecturer_id
          WHERE e.student_id = ?
          ORDER BY c.code'
    );
    $stmt->execute([(int)$me['id']]);

    $relStmt = $pdo->prepare('SELECT * FROM final_grades WHERE student_id = ?');
    $relStmt->execute([(int)$me['id']]);
    $released = [];
    foreach ($relStmt->fetchAll() as $row) {
        $released[(int)$row['course_id']] = $row;
    }

    foreach ($stmt->fetchAll() as $c) {
        $t = calculate_CA($pdo, (int)$c['id'], (int)$me['id']);
        $results[] = ['course' => $c, 'totals' => $t];
    }

    if (!$results) {
        $note = 'You are not enrolled in any course yet.';
    }
} else {
    $note = 'Your student profile is missing. Contact the administrator.';
}

$page_title = 'My Results';
require __DIR__ . '/../includes/header.php';
require __DIR__ . '/_nav.php';
?>

<main class="page">
  <div class="eyebrow">My Records</div>
  <h1 class="page-title">My Results</h1>
  <hr class="gold-bar">
  <p class="page-sub">Attendance /10 · CA /30 · Exam /60 = Total /100. Calculated live from your lecturers' entries.</p>

  <?php if ($note): ?>
    <div class="empty"><?= htmlspecialchars($note) ?></div>
  <?php else: ?>
    <?php foreach ($results as $r): $c = $r['course']; $t = $r['totals'];
          $rel = $released[(int)$c['id']] ?? null; ?>
      <h2 class="h3"><?= htmlspecialchars($c['code'] . ' — ' . $c['title']) ?></h2>

      <?php if ($rel): ?>
        <div class="alert alert-success">
          Final result released <?= $rel['graded_at'] ? htmlspecialchars(date('d M Y', strtotime($rel['graded_at']))) : 'recently' ?>
          — <strong><?= number_format($rel['final_score'], 2) ?> / 100</strong>
          &middot; <?= $rel['final_score'] >= $c['pass_mark'] ? 'PASS' : 'FAIL' ?>
          (pass mark <?= $c['pass_mark'] + 0 ?>)
          &middot; Grade letter: <?= $rel['grade_letter'] !== null
              ? htmlspecialchars($rel['grade_letter'])
              : 'pending — bands not yet confirmed' ?>
        </div>
      <?php endif; ?>

      <?php if (!$t['weights_ok']): ?>
        <div class="alert alert-error">
          Components not finalised (marks add up to <?= $t['weight_total'] + 0 ?>, not 100) — totals appear when they reach 100.
        </div>
      <?php elseif ($t['entered'] === 0): ?>
        <div class="empty">No marks entered yet for this course.</div>
      <?php else: ?>
        <table class="table mb-32">
          <thead>
            <tr>
              <th>Block</th>
              <th class="num">Score</th>
              <th class="num">Out of</th>
              <th class="num">Entered</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>Attendance</td>
              <td class="num"><?= number_format($t['attendance'], 2) ?></td>
              <td class="num">10</td>
              <td class="muted"><?= $t['entered'] ?>/<?= $t['components'] ?> components</td>
            </tr>
            <tr>
              <td>Continuous Assessment (CA)</td>
              <td class="num"><?= number_format($t['ca'], 2) ?></td>
              <td class="num">30</td>
              <td class="muted">practical + assignment + written</td>
            </tr>
            <tr>
              <td>Final Exam</td>
              <td class="num"><?= number_format($t['exam'], 2) ?></td>
              <td class="num">60</td>
              <td class="muted">&nbsp;</td>
            </tr>
            <tr>
              <td><strong>Total</strong></td>
              <td class="num"><strong><?= number_format($t['total'], 2) ?></strong></td>
              <td class="num"><strong>100</strong></td>
              <td class="muted"><?= number_format($t['percent'], 1) ?>%</td>
            </tr>
            <tr>
              <td>Status</td>
              <td class="num" colspan="3">
                <?php if (!$t['weights_ok']): ?>
                  <span class="muted">—</span>
                <?php elseif ($t['entered'] < $t['components']): ?>
                  <span class="muted">marks incomplete (<?= $t['entered'] ?>/<?= $t['components'] ?>)</span>
                <?php else: ?>
                  <span class="status <?= $t['total'] >= $c['pass_mark'] ? 'status-pass' : 'status-fail' ?>">
                    <?= $t['total'] >= $c['pass_mark'] ? 'Pass' : 'Fail' ?>
                  </span>
                  <span class="muted">live</span>
                <?php endif; ?>
              </td>
            </tr>
          </tbody>
        </table>
        <p class="hint">
          Lecturer: <?= htmlspecialchars($c['lecturer_name']) ?>
          &middot; pass mark <?= $c['pass_mark'] + 0 ?>%
          &middot; grades released after final compilation (Iteration 3).
        </p>
      <?php endif; ?>
    <?php endforeach; ?>
  <?php endif; ?>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
