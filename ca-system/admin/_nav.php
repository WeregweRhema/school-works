<?php
/**
 * CATUC CA System — admin sub-navigation partial
 * Usage: require __DIR__ . '/_nav.php';   (after header.php)
 */
$active = basename($_SERVER['PHP_SELF']);
$links = [
    'index.php'  => 'Dashboard',
    'users.php'  => 'Users',
    'courses.php'=> 'Courses',
    'results.php'=> 'Results',
];
?>
<nav class="subnav no-print">
  <div class="subnav-inner">
    <?php foreach ($links as $file => $label): ?>
      <a href="<?= $file ?>" class="<?= $active === $file ? 'active' : '' ?>"><?= $label ?></a>
    <?php endforeach; ?>
  </div>
</nav>
