<?php
session_start();

if(!isset($_SESSION['user_id']))
{
    header("Location: ../login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Company Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">

<h2>Welcome <?php echo $_SESSION['name']; ?></h2>

<p>Company Dashboard</p>

<a href="post_job.php"
class="btn btn-primary">

Post Job

</a>

<a href="../logout.php"
class="btn btn-danger">

Logout

</a>
<a href="applicants.php"
class="btn btn-success">

View Applicants

</a>
</div>

</body>
</html>