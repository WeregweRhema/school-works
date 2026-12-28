<?php
/**
 * CATUC CA System — Admin: read-only results overview across all courses.
 * Oversight only: admins never enter marks or release results (lecturer's
 * job, F7/F9) — this page only counts what the system already derived.
 */
require __DIR__ . '/../includes/db.php';
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/functions.php';

require_role('admin');

$courses = $pdo->query(
    'SELECT c.*, u.name AS lecturer_name,
            (SELECT COUNT(*) FROM enrollment e WHERE e.course_id = c.id) AS enrolled
       FROM courses c
       JOIN users u ON u.id = c.lecturer_id
      ORDER BY c.code'
)->fetchAll();

$overview = [];
$totals   = ['courses' => 0, 'enrolled' => 0, 'released_courses' => 0, 'released_results' => 0];

foreach ($courses as $c) {
    $structure = course_structure($pdo, (int)$c['id']);
    $rows      = course_results($pdo, $c);
    $released  = released_grades($pdo, (int)$c['id']);

    $complete = 0;
    $passed   = 0;
    $below    = 0;
    foreach ($rows as $r) {
        if (!$r['complete']) {
            continue;
        }
        $complete++;
        if ($r['pass']) {
            $passed++;
        } else {
            $below++;
        }
    }

    $overview[] = [
        'course'    => $c,
        'ok'        => $structure['weights_ok'],
        'students'  => count($rows),
        'complete'  => $complete,
        'passed'    => $passed,
        'below'     => $below,
        'released'  => $released,
    ];

    $totals['courses']++;
    $totals['enrolled'] += (int)$c['enrolled'];
    if ($released) {
        $totals['released_courses']++;
        $totals['released_results'] += count($released);
    }
}

$page_title = 'Results Overview';
require __DIR__ . '/../includes/header.php';
require __DIR__ . '/_nav.php';
?>

<main class="page">
  <div class="eyebrow">Administration</div>
  <h1 class="page-title">Results Overview</h1>
  <hr class="gold-bar">
  <p class="page-sub">Pass/fail across every course — read-only. Lecturers enter and release marks.</p>

  <table class="table mb-32 narrow">
    <tbody>
      <tr><td>Courses</td><td class="num"><?= (int)$totals['courses'] ?></td></tr>
      <tr><td>Enrollments</td><td class="num"><?= (int)$totals['enrolled'] ?></td></tr>
      <tr><td>Courses released</td><td class="num"><?= (int)$totals['released_courses'] ?></td></tr>
      <tr><td>Results released</td><td class="num"><?= (int)$totals['released_results'] ?></td></tr>
    </tbody>
  </table>

  <?php if (!$overview): ?>
    <div class="empty">No courses yet — <a href="courses.php">create the first one</a>.</div>
  <?php else: ?>
    <table class="table">
      <thead>
        <tr>
          <th>Code</th>
          <th>Title</th>
          <th>Lecturer</th>
          <th class="num">Students</th>
          <th class="num">Marks complete</th>
          <th class="num">Pass</th>
          <th class="num">Below</th>
          <th>Release</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($overview as $o): $c = $o['course']; ?>
        <tr>
          <td><?= htmlspecialchars($c['code']) ?></td>
          <td><?= htmlspecialchars($c['title']) ?></td>
          <td><?= htmlspecialchars($c['lecturer_name']) ?></td>
          <td class="num"><?= $o['students'] ?></td>
          <?php if (!$o['ok']): ?>
            <td class="num" colspan="3"><span class="muted">marks ≠ 100</span></td>
          <?php else: ?>
            <td class="num"><?= $o['complete'] ?></td>
            <td class="num"><?= $o['passed'] ?></td>
            <td class="num">
              <?= $o['below'] > 0 ? '<strong class="status-fail">' . $o['below'] . '</strong>' : '0' ?>
            </td>
          <?php endif; ?>
          <td>
            <?php if ($o['released']): ?>
              Released (<?= count($o['released']) ?>)
            <?php else: ?>
              <span class="muted">—</span>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <p class="hint">
      "marks ≠ 100" means that course's components don't add up yet — fix it in
      the Components page (lecturer). Below counts only students with every mark
      entered. Grade letters appear once the school confirms the bands.
    </p>
  <?php endif; ?>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
