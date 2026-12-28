<?php
/**
 * CATUC CA System — lecturer sub-navigation partial
 */
$active = basename($_SERVER['PHP_SELF']);
$links = [
    'index.php'      => 'Dashboard',
    'scores.php'     => 'Enter Scores',
    'assessments.php'=> 'Components',
    'results.php'    => 'Results',
    'students.php'   => 'Course Roster',
];
?>
<nav class="subnav no-print">
  <div class="subnav-inner">
    <?php foreach ($links as $file => $label): ?>
      <a href="<?= $file ?>" class="<?= $active === $file ? 'active' : '' ?>"><?= $label ?></a>
    <?php endforeach; ?>
  </div>
</nav>
