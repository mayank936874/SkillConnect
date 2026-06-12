<?php
session_start();
include("../config/db.php");

$students = mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM users WHERE role='student'"));

$companies = mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM users WHERE role='company'"));

$jobs = mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM jobs"));

$applications = mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM applications"));
?>

<!DOCTYPE html>
<html>
<head>

<title>Admin Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>Admin Dashboard</h2>

<div class="row">

<div class="col-md-3">
<div class="card text-center shadow">
<div class="card-body">
<h1><?php echo $students; ?></h1>
<p>Students</p>
</div>
</div>
</div>

<div class="col-md-3">
<div class="card text-center shadow">
<div class="card-body">
<h1><?php echo $companies; ?></h1>
<p>Companies</p>
</div>
</div>
</div>

<div class="col-md-3">
<div class="card text-center shadow">
<div class="card-body">
<h1><?php echo $jobs; ?></h1>
<p>Jobs</p>
</div>
</div>
</div>

<div class="col-md-3">
<div class="card text-center shadow">
<div class="card-body">
<h1><?php echo $applications; ?></h1>
<p>Applications</p>
</div>
</div>
</div>

</div>

<br>

<a href="../logout.php" class="btn btn-danger">
Logout
</a>

</div>

</body>
</html>