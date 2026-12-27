<?php
/**
 * CATUC CA System — Admin: create courses and assign lecturers (F2)
 */
require __DIR__ . '/../includes/db.php';
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/functions.php';

require_role('admin');

$errors  = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'create') {
    $code       = strtoupper(trim($_POST['code'] ?? ''));
    $title      = trim($_POST['title'] ?? '');
    $lecturerId = (int)($_POST['lecturer_id'] ?? 0);
    $caMax      = (float)($_POST['ca_max'] ?? 0);
    $examMax    = (float)($_POST['exam_max'] ?? 0);
    $passMark   = (float)($_POST['pass_mark'] ?? 50);
    $semester   = trim($_POST['semester'] ?? '2026/27');

    if ($code === '')                                $errors[] = 'Course code is required (e.g. CSC 204).';
    if ($title === '')                               $errors[] = 'Course title is required.';
    if ($lecturerId <= 0)                            $errors[] = 'Assign a lecturer.';
    if ($caMax <= 0 || $examMax <= 0)                $errors[] = 'CA and exam marks must be greater than 0.';
    if (abs(($caMax + $examMax) - 100) > 0.001) {
        $errors[] = "CA ({$caMax}) + exam ({$examMax}) must total 100 marks.";
    }
    if ($passMark <= 0 || $passMark > 100)           $errors[] = 'Pass mark must be between 1 and 100 percent.';

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO courses (code, title, lecturer_id, ca_max, exam_max, pass_mark, semester)
                 VALUES (?, ?, ?, ?, ?, ?, ?)'
            );
            $stmt->execute([$code, $title, $lecturerId, $caMax, $examMax, $passMark, $semester]);
            $success = "Course {$code} — {$title} created.";
        } catch (PDOException $e) {
            $errors[] = ($e->errorInfo[1] ?? 0) == 1062
                ? "Course {$code} already exists this semester."
                : 'Could not save the course. Check the fields and try again.';
        }
    }
}

$lecturers = $pdo->query(
    "SELECT id, name FROM users WHERE role = 'lecturer' AND active = 1 ORDER BY name"
)->fetchAll();

$courses = $pdo->query(
    'SELECT c.*, u.name AS lecturer_name,
            (SELECT COUNT(*) FROM enrollment e WHERE e.course_id = c.id) AS students
       FROM courses c
       JOIN users u ON u.id = c.lecturer_id
      ORDER BY c.code'
)->fetchAll();

$page_title = 'Courses';
require __DIR__ . '/../includes/header.php';
require __DIR__ . '/_nav.php';
?>

<main class="page">
  <div class="eyebrow">Administration</div>
  <h1 class="page-title">Courses</h1>
  <hr class="gold-bar">
  <p class="page-sub">Create courses and assign the lecturer responsible.</p>

  <?php if ($success): ?>
    <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
  <?php endif; ?>
  <?php if ($errors): ?>
    <div class="alert alert-error"><?= htmlspecialchars(implode(' ', $errors)) ?></div>
  <?php endif; ?>

  <?php if (!$lecturers): ?>
    <div class="alert alert-error">
      No lecturers yet — <a href="users.php">create a lecturer account</a> first.
    </div>
  <?php else: ?>
    <h2 class="h3">Create course</h2>
    <form method="post" autocomplete="off" class="mb-32">
      <input type="hidden" name="action" value="create">
      <div class="form-row">
        <div class="field">
          <label class="label" for="code">Code</label>
          <input class="input" type="text" id="code" name="code" placeholder="CSC 204"
                 value="<?= htmlspecialchars($_POST['code'] ?? '') ?>" required>
        </div>
        <div class="field grow">
          <label class="label" for="title">Title</label>
          <input class="input" type="text" id="title" name="title" placeholder="Data Structures"
                 value="<?= htmlspecialchars($_POST['title'] ?? '') ?>" required>
        </div>
        <div class="field grow">
          <label class="label" for="lecturer_id">Lecturer</label>
          <select class="select" id="lecturer_id" name="lecturer_id" required>
            <option value="">— select —</option>
            <?php foreach ($lecturers as $l): ?>
              <option value="<?= $l['id'] ?>"
                <?= (int)($_POST['lecturer_id'] ?? 0) === (int)$l['id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($l['name']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="field">
          <label class="label" for="ca_max">CA /100</label>
          <input class="input" type="number" id="ca_max" name="ca_max" min="1" max="99"
                 value="<?= htmlspecialchars($_POST['ca_max'] ?? '40') ?>">
        </div>
        <div class="field">
          <label class="label" for="exam_max">Exam /100</label>
          <input class="input" type="number" id="exam_max" name="exam_max" min="1" max="99"
                 value="<?= htmlspecialchars($_POST['exam_max'] ?? '60') ?>">
        </div>
        <div class="field">
          <label class="label" for="pass_mark">Pass %</label>
          <input class="input" type="number" id="pass_mark" name="pass_mark" min="1" max="100"
                 value="<?= htmlspecialchars($_POST['pass_mark'] ?? '50') ?>">
        </div>
        <div class="field">
          <label class="label" for="semester">Semester</label>
          <input class="input" type="text" id="semester" name="semester"
                 value="<?= htmlspecialchars($_POST['semester'] ?? '2026/27') ?>">
        </div>
        <button class="btn btn-primary" type="submit">Create</button>
      </div>
      <p class="hint">
        CA + exam must total 100 (e.g. 40 + 60, or 30 + 70).
      </p>
    </form>
  <?php endif; ?>

  <h2 class="h3">All courses (<?= count($courses) ?>)</h2>

  <?php if (!$courses): ?>
    <div class="empty">No courses yet — create the first one above.</div>
  <?php else: ?>
    <table class="table">
      <thead>
        <tr>
          <th>Code</th>
          <th>Title</th>
          <th>Lecturer</th>
          <th class="num">CA / Exam</th>
          <th class="num">Pass %</th>
          <th class="num">Students</th>
          <th>Semester</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($courses as $c): ?>
        <tr>
          <td><?= htmlspecialchars($c['code']) ?></td>
          <td><?= htmlspecialchars($c['title']) ?></td>
          <td><?= htmlspecialchars($c['lecturer_name']) ?></td>
          <td class="num"><?= $c['ca_max'] + 0 ?> / <?= $c['exam_max'] + 0 ?></td>
          <td class="num"><?= $c['pass_mark'] + 0 ?></td>
          <td class="num"><?= (int)$c['students'] ?></td>
          <td><?= htmlspecialchars($c['semester']) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
