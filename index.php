<?php
include("config/db.php");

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
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>SkillConnect | Internship & Job Portal</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    font-family: 'Segoe UI', sans-serif;
}

.hero{
    min-height:90vh;
    display:flex;
    align-items:center;
    background:linear-gradient(135deg,#0d6efd,#6610f2);
    color:white;
}

.hero h1{
    font-size:4rem;
    font-weight:bold;
}

.hero p{
    font-size:1.3rem;
}

.stat-card{
    transition:0.3s;
}

.stat-card:hover{
    transform:translateY(-8px);
}

.feature-card{
    transition:0.3s;
}

.feature-card:hover{
    transform:scale(1.03);
}

footer{
    background:#212529;
    color:white;
    padding:30px;
    text-align:center;
}

</style>

</head>

<body>

<!-- Navbar -->

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">

<div class="container">

<a class="navbar-brand fw-bold" href="#">
SkillConnect
</a>

<button class="navbar-toggler"
type="button"
data-bs-toggle="collapse"
data-bs-target="#nav">

<span class="navbar-toggler-icon"></span>

</button>

<div class="collapse navbar-collapse" id="nav">

<ul class="navbar-nav ms-auto">

<li class="nav-item">
<a class="nav-link" href="index.php">Home</a>
</li>

<li class="nav-item">
<a class="nav-link" href="login.php">Login</a>
</li>

<li class="nav-item">
<a class="nav-link" href="register.php">Register</a>
</li>

</ul>

</div>

</div>

</nav>

<!-- Hero Section -->

<section class="hero">

<div class="container">

<div class="row align-items-center">

<div class="col-md-6">

<h1>SkillConnect</h1>

<p>
Connecting Students with Career Opportunities and Helping Companies Find Talent.
</p>

<a href="register.php"
class="btn btn-light btn-lg me-2">

Get Started

</a>

<a href="login.php"
class="btn btn-outline-light btn-lg">

Login

</a>

</div>

<div class="col-md-6 text-center">

<img
src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
width="350">

</div>

</div>

</div>

</section>

<!-- Statistics -->

<section class="container py-5">

<h2 class="text-center mb-5">
Platform Statistics
</h2>

<div class="row text-center">

<div class="col-md-3">

<div class="card shadow stat-card">

<div class="card-body">

<h1>100+</h1>

<p>Students</p>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card shadow stat-card">

<div class="card-body">

<h1>50+</h1>

<p>Companies</p>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card shadow stat-card">

<div class="card-body">

<h1>200+</h1>

<p>Jobs</p>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card shadow stat-card">

<div class="card-body">

<h1>500+</h1>

<p>Applications</p>

</div>

</div>

</div>

</div>

</section>

<!-- Features -->

<section class="bg-light py-5">

<div class="container">

<h2 class="text-center mb-5">
Why Choose SkillConnect?
</h2>

<div class="row">

<div class="col-md-4">

<div class="card feature-card shadow">

<div class="card-body">

<h4>Job Discovery</h4>

<p>
Students can easily browse and discover internships and job opportunities.
</p>

</div>

</div>

</div>

<div class="col-md-4">

<div class="card feature-card shadow">

<div class="card-body">

<h4>Easy Applications</h4>

<p>
Apply to jobs quickly using a simple and user-friendly interface.
</p>

</div>

</div>

</div>

<div class="col-md-4">

<div class="card feature-card shadow">

<div class="card-body">

<h4>Talent Hiring</h4>

<p>
Companies can post jobs and hire skilled candidates efficiently.
</p>

</div>

</div>

</div>

</div>

</div>

</section>

<!-- SDG Section -->

<section class="container py-5">

<h2 class="text-center mb-4">
Supporting SDG 8
</h2>

<div class="card shadow">

<div class="card-body">

<h4>Decent Work and Economic Growth</h4>

<p>

SkillConnect contributes to the United Nations Sustainable Development Goal 8 by creating employment opportunities for students and fresh graduates while helping organizations discover talented individuals.

</p>

</div>

</div>

</section>

<!-- Footer -->

<footer>

<h4>SkillConnect</h4>

<p>
Internship & Job Portal for Students and Companies
</p>

<p>
© 2026 SkillConnect. All Rights Reserved.
</p>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>