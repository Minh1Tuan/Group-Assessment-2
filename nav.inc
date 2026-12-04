<?php
/*
  nav.inc: shared main menu.
  Set $current_page (e.g. "jobs") before including header.inc so the
  matching link gets aria-current="page".
  The last item shows "Login" for visitors, or "Hello, <name>" with a
  Log out menu for a logged-in manager. The page must load auth.inc at
  the very top (before any HTML) for the logged-in state to show.
*/
$nav_links = [
  "index" => "Home",
  "jobs"  => "Jobs",
  "apply" => "Apply",
  "about" => "About Us",
];
$current_page = $current_page ?? "";
$nav_username = function_exists("current_username") ? current_username() : null;
?>
<nav aria-label="Main">
  <ul>
<?php foreach ($nav_links as $page => $label): ?>
    <li><a href="<?php echo $page; ?>.php"<?php if ($page === $current_page) echo ' aria-current="page"'; ?>><?php echo $label; ?></a></li>
<?php endforeach; ?>
<?php if ($nav_username !== null): ?>
    <li class="nav-user">
      <details class="user-menu">
        <summary>Hello, <?php echo htmlspecialchars($nav_username, ENT_QUOTES, "UTF-8"); ?></summary>
        <ul class="user-menu-list">
          <li><a href="manage.php">Manage EOIs</a></li>
          <li>
            <form action="logout.php" method="post">
              <?php echo csrf_field(); ?>
              <button type="submit">Log out</button>
            </form>
          </li>
        </ul>
      </details>
    </li>
<?php else: ?>
    <li><a href="login.php"<?php if ($current_page === "login") echo ' aria-current="page"'; ?>>Login</a></li>
<?php endif; ?>
  </ul>
</nav>
<?php if ($nav_username !== null): ?>
<script>
  document.addEventListener("click", function (event) {
    var menu = document.querySelector(".user-menu");
    if (menu && !menu.contains(event.target)) { menu.removeAttribute("open"); }
  });
  document.addEventListener("keydown", function (event) {
    var menu = document.querySelector(".user-menu");
    if (menu && event.key === "Escape") { menu.removeAttribute("open"); menu.querySelector("summary").focus(); }
  });
</script>
<?php endif; ?>
