<?php
session_start();
include "db.php";

// check admin login
if(!isset($_SESSION['username'])){
    header("Location: Login.php");
    exit();
}

// approve student
if(isset($_GET['approve_id'])){
    $id = intval($_GET['approve_id']);

    $sql = "UPDATE students SET status='approved' WHERE id=$id";
    $conn->query($sql);

    header("Location: students.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>
<link rel="stylesheet" href="Design.css">
</head>

<body>

<div class="dashboard">

<h1>Admin Dashboard</h1>

<div class="cards">

<a href="students.php" class="card">
<h3>Students</h3>
<p>Approve Registered Students</p>
</a>

<a href="create_exam.php" class="card">
<h3>Create Exam</h3>
<p>Create Question Paper</p>
</a>

<a href="Results.php" class="card">
<h3>Results</h3>
<p>View Student Results</p>
</a>

<a href="Login.php" class="card logout">
<h3>Logout</h3>
</a>

</div>

</div>

</body>
</html>