<?php

session_start();
include("../config/db.php");

if(!isset($_SESSION['user_id']))
{
    header("Location: ../login.php");
    exit();
}

$company_id = $_SESSION['user_id'];

$query = mysqli_query($conn,"
SELECT
applications.id,
applications.status,
users.name,
users.email,
jobs.job_title

FROM applications

JOIN users
ON applications.student_id = users.id

JOIN jobs
ON applications.job_id = jobs.id

WHERE jobs.company_id = '$company_id'
");

?>

<!DOCTYPE html>
<html>
<head>

<title>Applicants</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>Applicants</h2>

<table class="table table-bordered">

<tr>
<th>Student Name</th>
<th>Email</th>
<th>Job Applied</th>
<th>Status</th>
</tr>

<?php

while($row=mysqli_fetch_assoc($query))
{
?>

<tr>

<td><?php echo $row['name']; ?></td>

<td><?php echo $row['email']; ?></td>

<td><?php echo $row['job_title']; ?></td>

<td><?php echo $row['status']; ?></td>

</tr>

<?php
}
?>

</table>

</div>

</body>
</html>