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
<title>Student Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">

<h2>
Welcome
<?php echo $_SESSION['name']; ?>
</h2>

<p>Student Dashboard</p>

<a href="jobs.php"
class="btn btn-primary">

View Jobs

</a>

<a href="../logout.php"
class="btn btn-danger">

Logout

</a>
<a href="my_applications.php"
class="btn btn-success">

My Applications

</a>
</div>

</body>
</html>