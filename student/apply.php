
<?php

session_start();
include("../config/db.php");

if(!isset($_SESSION['user_id']))
{
    header("Location: ../login.php");
    exit();
}
$job_id = $_GET['id'];

if(isset($_POST['apply']))
{
    $student_id = $_SESSION['user_id'];

    $resume = $_FILES['resume']['name'];
    $tmp = $_FILES['resume']['tmp_name'];

    $folder = "../uploads/resumes/" . time() . "_" . $resume;

    move_uploaded_file($tmp,$folder);

    $sql = "INSERT INTO applications
    (job_id,student_id,resume)
    VALUES
    ('$job_id','$student_id','$folder')";

    if(mysqli_query($conn,$sql))
    {
        $message = "Application Submitted Successfully";
    }
}

?>

<!DOCTYPE html>
<html>

<head>

<title>Apply Job</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>Apply For Job</h2>

<?php

if($message!="")
{
    echo "<div class='alert alert-success'>$message</div>";
}

?>

<form method="POST" enctype="multipart/form-data">

<div class="mb-3">

<label>Upload Resume (PDF)</label>

<input
type="file"
name="resume"
class="form-control"
required>

</div>

<button
type="submit"
name="apply"
class="btn btn-success">

Apply Now

</button>

</form>

</body>

</html>