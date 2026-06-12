<nav class="navbar navbar-expand-lg navbar-dark bg-dark">

<div class="container">

<a class="navbar-brand fw-bold" href="/SkillConnect">
SkillConnect
</a>

<ul class="navbar-nav ms-auto">

<?php if(isset($_SESSION['user_id'])) { ?>

<li class="nav-item">
<a class="nav-link" href="/SkillConnect/logout.php">
Logout
</a>
</li>

<?php } else { ?>
<li class="nav-item">
<a class="nav-link" href="/SkillConnect/index.php">
Home
</a>
</li>

<li class="nav-item">
<a class="nav-link" href="/SkillConnect/login.php">
Login
</a>
</li>

<li class="nav-item">
<a class="nav-link" href="/SkillConnect/register.php">
Register
</a>
</li>



<?php } ?>

</ul>

</div>

</nav>