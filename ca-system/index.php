<?php
/**
 * CATUC CA System — entry point: the login page
 * Design: centered certificate panel (see docs/styleguide.md)
 */
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/auth.php';
require __DIR__ . '/includes/functions.php';

// Already signed in? Go straight to your dashboard.
if (isset($_SESSION['user_id'])) {
    header('Location: ' . home_for($_SESSION['role']));
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $matricule = trim($_POST['matricule'] ?? '');
    $password  = $_POST['password'] ?? '';

    if ($matricule === '' || $password === '') {
        $error = 'Enter your ID and password.';
    } else {
        $user = attempt_login($matricule, $password);
        if ($user) {
            header('Location: ' . home_for($user['role']));
            exit;
        }
        // Deliberately vague (spec F15): no hint of which part was wrong.
        $error = 'Invalid ID or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Sign in · CATUC Continuous Assessment System</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Libre+Baskerville:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<main class="login-page">
  <div class="login-panel">
    <div class="login-panel-inner">

      <img class="crest" src="assets/img/catuc-logo.svg" alt="CATUC crest">
      <div class="eyebrow">Catholic University of Cameroon</div>
      <h1>Continuous Assessment System</h1>
      <div class="system-name">Bamenda, Cameroon</div>
      <hr class="gold-bar">

      <?php if ($error): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <form method="post" autocomplete="off">
        <div class="field">
          <label class="label" for="matricule">Matricule / Staff ID</label>
          <input class="input" type="text" id="matricule" name="matricule"
                 value="<?= htmlspecialchars($_POST['matricule'] ?? '') ?>" required autofocus>
        </div>
        <div class="field">
          <label class="label" for="password">Password</label>
          <input class="input" type="password" id="password" name="password" required>
        </div>
        <button class="btn btn-primary btn-block" type="submit">Sign In</button>
      </form>

      <div class="motto">Fides &middot; Ratio &middot; Sapientia</div>

    </div>
  </div>
</main>

</body>
</html>
