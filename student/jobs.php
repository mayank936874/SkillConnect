<?php

session_start();
include("../config/db.php");

if(!isset($_SESSION['user_id']))
{
    header("Location: ../login.php");
    exit();
}

$query = mysqli_query($conn,"
SELECT jobs.*, users.name AS company_name
FROM jobs
JOIN users
ON jobs.company_id = users.id
ORDER BY jobs.id DESC
");

?>

<!DOCTYPE html>
<html>

<head>

<title>Available Jobs</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>Available Jobs</h2>

<a href="dashboard.php" class="btn btn-secondary mb-3">
Dashboard
</a>

<?php

while($job = mysqli_fetch_assoc($query))
{
?>

<div class="card mb-3 shadow">

<div class="card-body">

<h4>
<?php echo $job['job_title']; ?>
</h4>

<p>
<strong>Company:</strong>
<?php echo $job['company_name']; ?>
</p>

<p>
<strong>Location:</strong>
<?php echo $job['location']; ?>
</p>

<p>
<strong>Salary:</strong>
₹<?php echo $job['salary']; ?>
</p>

<p>
<?php echo $job['job_description']; ?>
</p>

<a href="apply.php?id=<?php echo $job['id']; ?>"
class="btn btn-success">

Apply

</a>

</div>

</div>

<?php
}
?>

</div>

</body>
</html>