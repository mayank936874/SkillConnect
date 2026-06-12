<?php include("includes/navbar.php"); ?>
<?php
session_start();
include("config/db.php");

$message = "";

if(isset($_POST['login']))
{
    $email = mysqli_real_escape_string($conn,$_POST['email']);
    $password = $_POST['password'];

    $query = mysqli_query($conn,
    "SELECT * FROM users WHERE email='$email'");

    if(mysqli_num_rows($query) == 1)
    {
        $user = mysqli_fetch_assoc($query);

        if(password_verify($password,$user['password']))
        {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['role'] = $user['role'];

            if($user['role']=="student")
            {
                header("Location: student/dashboard.php");
                exit();
            }

            if($user['role']=="company")
            {
                header("Location: company/dashboard.php");
                exit();
            }

            if($user['role']=="admin")
            {
                header("Location: admin/dashboard.php");
                exit();
            }
        }
        else
        {
            $message = "Invalid Password";
        }
    }
    else
    {
        $message = "User Not Found";
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-5">

<div class="card shadow">

<div class="card-header text-center">
<h2>SkillConnect Login</h2>
</div>

<div class="card-body">

<?php
if($message!="")
{
    echo "<div class='alert alert-danger'>$message</div>";
}
?>

<form method="POST">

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

<button
type="submit"
name="login"
class="btn btn-success w-100">

Login

</button>

</form>

<br>

<a href="register.php">
Create New Account
</a>

</div>

</div>

</div>

</div>

</div>

</body>
</html>