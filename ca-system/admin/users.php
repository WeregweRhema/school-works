<?php
/**
 * CATUC CA System — Admin: manage user accounts (F1, F4)
 * Create lecturer/student/admin accounts, deactivate them.
 */
require __DIR__ . '/../includes/db.php';
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/functions.php';

require_role('admin');

$errors  = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // ---- Toggle active flag (never allow deactivating the admin account) ----
    if ($action === 'toggle') {
        $id = (int)($_POST['id'] ?? 0);
        $stmt = $pdo->prepare(
            "UPDATE users SET active = 1 - active WHERE id = ? AND matricule <> 'admin'"
        );
        $stmt->execute([$id]);
        $success = $stmt->rowCount()
            ? 'Account status updated.'
            : 'The administrator account cannot be deactivated.';
    }

    // ---- Create a new account ----
    if ($action === 'create') {
        $matricule = trim($_POST['matricule'] ?? '');
        $name      = trim($_POST['name'] ?? '');
        $email     = trim($_POST['email'] ?? '');
        $role      = $_POST['role'] ?? '';
        $password  = $_POST['password'] ?? '';

        // Validation (F16) — calm, specific messages
        if ($matricule === '')                  $errors[] = 'Matricule / Staff ID is required.';
        if ($name === '')                       $errors[] = 'Full name is required.';
        if (!in_array($role, ['admin', 'lecturer', 'student'], true)) {
                                                $errors[] = 'Choose a valid role.';
        }
        if (strlen($password) < 8)              $errors[] = 'Password must be at least 8 characters.';
        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                                                $errors[] = 'Email address is not valid.';
        }

        if (!$errors) {
            try {
                $pdo->beginTransaction();

                $stmt = $pdo->prepare(
                    'INSERT INTO users (matricule, name, email, password_hash, role)
                     VALUES (?, ?, ?, ?, ?)'
                );
                $stmt->execute([
                    $matricule,
                    $name,
                    $email !== '' ? $email : null,
                    password_hash($password, PASSWORD_DEFAULT),   // F17 — never plaintext
                    $role,
                ]);
                $newId = (int)$pdo->lastInsertId();

                // Students also get a profile row
                if ($role === 'student') {
                    $pdo->prepare('INSERT INTO students (user_id) VALUES (?)')
                        ->execute([$newId]);
                }

                $pdo->commit();
                $success = "Account created for {$name} ({$matricule}).";
            } catch (PDOException $e) {
                $pdo->rollBack();
                // 1062 = duplicate key (matricule or email already taken)
                $errors[] = ($e->errorInfo[1] ?? 0) == 1062
                    ? 'That matricule or email already exists.'
                    : 'Could not save the account. Check the fields and try again.';
            }
        }
    }
}

$users = $pdo->query(
    'SELECT id, matricule, name, email, role, active, created_at
       FROM users
      ORDER BY FIELD(role, "admin", "lecturer", "student"), name'
)->fetchAll();

$page_title = 'Manage Users';
require __DIR__ . '/../includes/header.php';
require __DIR__ . '/_nav.php';
?>

<main class="page">
  <div class="eyebrow">Administration</div>
  <h1 class="page-title">User Accounts</h1>
  <hr class="gold-bar">
  <p class="page-sub">Create and manage lecturer, student and administrator accounts.</p>

  <?php if ($success): ?>
    <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
  <?php endif; ?>
  <?php if ($errors): ?>
    <div class="alert alert-error"><?= htmlspecialchars(implode(' ', $errors)) ?></div>
  <?php endif; ?>

  <h2 class="h3">Create account</h2>
  <form method="post" autocomplete="off" class="mb-32">
    <input type="hidden" name="action" value="create">
    <div class="form-row">
      <div class="field">
        <label class="label" for="matricule">Matricule / Staff ID</label>
        <input class="input" type="text" id="matricule" name="matricule"
               value="<?= htmlspecialchars($_POST['matricule'] ?? '') ?>" required>
      </div>
      <div class="field grow">
        <label class="label" for="name">Full name</label>
        <input class="input" type="text" id="name" name="name"
               value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
      </div>
      <div class="field grow">
        <label class="label" for="email">Email (optional)</label>
        <input class="input" type="email" id="email" name="email"
               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
      </div>
      <div class="field">
        <label class="label" for="role">Role</label>
        <select class="select" id="role" name="role" required>
          <option value="student">Student</option>
          <option value="lecturer">Lecturer</option>
          <option value="admin">Admin</option>
        </select>
      </div>
      <div class="field">
        <label class="label" for="password">Initial password</label>
        <input class="input" type="text" id="password" name="password"
               placeholder="min. 8 characters" required>
      </div>
      <button class="btn btn-primary" type="submit">Create</button>
    </div>
  </form>

  <h2 class="h3">All accounts (<?= count($users) ?>)</h2>

  <?php if (!$users): ?>
    <div class="empty">No accounts yet — create the first one above.</div>
  <?php else: ?>
    <table class="table">
      <thead>
        <tr>
          <th>Matricule / ID</th>
          <th>Name</th>
          <th>Email</th>
          <th>Role</th>
          <th>Status</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($users as $u): ?>
        <tr>
          <td><?= htmlspecialchars($u['matricule']) ?></td>
          <td><?= htmlspecialchars($u['name']) ?></td>
          <td><?= htmlspecialchars($u['email'] ?? '—') ?></td>
          <td><?= htmlspecialchars(ucfirst($u['role'])) ?></td>
          <td><?= $u['active'] ? 'Active' : 'Inactive' ?></td>
          <td class="num">
            <?php if ($u['matricule'] !== 'admin'): ?>
            <form method="post" class="inline-form">
              <input type="hidden" name="action" value="toggle">
              <input type="hidden" name="id" value="<?= $u['id'] ?>">
              <button class="btn btn-outline btn-sm" type="submit">
                <?= $u['active'] ? 'Deactivate' : 'Reactivate' ?>
              </button>
            </form>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
