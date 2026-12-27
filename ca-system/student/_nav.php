<?php
/**
 * CATUC CA System — student sub-navigation partial
 */
$active = basename($_SERVER['PHP_SELF']);
$links = [
    'index.php'    => 'Dashboard',
    'courses.php'  => 'Available Courses',
    'results.php'  => 'My Results',
];
?>
<nav class="subnav no-print">
  <div class="subnav-inner">
    <?php foreach ($links as $file => $label): ?>
      <a href="<?= $file ?>" class="<?= $active === $file ? 'active' : '' ?>"><?= $label ?></a>
    <?php endforeach; ?>
  </div>
</nav>
