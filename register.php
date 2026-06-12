<?php include("includes/navbar.php"); ?>
<?php
include("config/db.php");

$message = "";

if(isset($_POST['register']))
{
    $name = mysqli_real_escape_string($conn,$_POST['name']);
    $email = mysqli_real_escape_string($conn,$_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    $check = mysqli_query($conn,
    "SELECT * FROM users WHERE email='$email'");

    if(mysqli_num_rows($check) > 0)
    {
        $message = "Email already exists!";
    }
    else
    {
        $sql = "INSERT INTO users(name,email,password,role)
                VALUES('$name','$email','$password','$role')";

        if(mysqli_query($conn,$sql))
        {
            $message = "Registration Successful!";
        }
        else
        {
            $message = "Error Occurred!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<title>SkillConnect Registration</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-6">

<div class="card shadow">

<div class="card-header text-center">
<h2>SkillConnect Register</h2>
</div>

<div class="card-body">

<?php
if($message!="")
{
    echo "<div class='alert alert-info'>$message</div>";
}
?>

<form method="POST">

<div class="mb-3">
<label>Name</label>
<input type="text"
name="name"
class="form-control"
required>
</div>

<div class="mb-3">
<label>Email</label>
<input type="email"
name="email"
class="form-control"
required>
</div>

<div class="mb-3">
<label>Password</label>
<input type="password"
name="password"
class="form-control"
required>
</div>

<div class="mb-3">
<label>Select Role</label>

<select name="role"
class="form-control"
required>

<option value="">Choose Role</option>

<option value="student">
Student
</option>

<option value="company">
Company
</option>

</select>

</div>

<button
type="submit"
name="register"
class="btn btn-primary w-100">

Register

</button>

</form>

<br>

<a href="login.php">
Already have an account? Login
</a>

</div>

</div>

</div>

</div>

</div>

</body>
</html>