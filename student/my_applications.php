<?php

session_start();
include("../config/db.php");

$student_id = $_SESSION['user_id'];

$query = mysqli_query($conn,"
SELECT jobs.job_title,
applications.status

FROM applications

JOIN jobs
ON applications.job_id = jobs.id

WHERE applications.student_id='$student_id'
");

?>

<!DOCTYPE html>
<html>
<head>

<title>My Applications</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>My Applications</h2>

<table class="table table-bordered">

<tr>
<th>Job Title</th>
<th>Status</th>
</tr>

<?php

while($row=mysqli_fetch_assoc($query))
{
?>

<tr>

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