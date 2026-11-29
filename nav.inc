<?php
/*
  nav.inc: shared main menu.
  Set $current_page (e.g. "jobs") before including header.inc so the
  matching link gets aria-current="page".
*/
$nav_links = [
  "index" => "Home",
  "jobs"  => "Jobs",
  "apply" => "Apply",
  "about" => "About Us",
];
$current_page = $current_page ?? "";
?>
<nav aria-label="Main">
  <ul>
<?php foreach ($nav_links as $page => $label): ?>
    <li><a href="<?php echo $page; ?>.php"<?php if ($page === $current_page) echo ' aria-current="page"'; ?>><?php echo $label; ?></a></li>
<?php endforeach; ?>
  </ul>
</nav>
