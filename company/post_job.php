<?php

session_start();
include("../config/db.php");

if(!isset($_SESSION['user_id']))
{
    header("Location: ../login.php");
    exit();
}

$message = "";

if(isset($_POST['postjob']))
{
    $company_id = $_SESSION['user_id'];

    $title = mysqli_real_escape_string($conn,$_POST['title']);
    $description = mysqli_real_escape_string($conn,$_POST['description']);
    $location = mysqli_real_escape_string($conn,$_POST['location']);
    $salary = mysqli_real_escape_string($conn,$_POST['salary']);

    $sql = "INSERT INTO jobs
            (company_id,job_title,job_description,location,salary)
            VALUES
            ('$company_id','$title','$description','$location','$salary')";

    if(mysqli_query($conn,$sql))
    {
        $message = "Job Posted Successfully";
    }
    else
    {
        $message = "Error Posting Job";
    }
}

?>

<!DOCTYPE html>
<html>

<head>

<title>Post Job</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>Post New Job</h2>

<?php
if($message!="")
{
    echo "<div class='alert alert-success'>$message</div>";
}
?>

<form method="POST">

<div class="mb-3">

<label>Job Title</label>

<input type="text"
name="title"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Description</label>

<textarea
name="description"
class="form-control"
required>
</textarea>

</div>

<div class="mb-3">

<label>Location</label>

<input type="text"
name="location"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Salary</label>

<input type="text"
name="salary"
class="form-control"
required>

</div>

<button
type="submit"
name="postjob"
class="btn btn-primary">

Post Job

</button>

</form>

</div>

</body>
</html>