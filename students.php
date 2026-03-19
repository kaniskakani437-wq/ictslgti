<?php
session_start();
include "db.php";

// Admin login check
if(!isset($_SESSION['username'])){
    header("Location: Login.php");
    exit();
}

// Approve student
if(isset($_GET['approve_id'])){

    $id = intval($_GET['approve_id']);

    if($id > 0){
        $stmt = $conn->prepare("UPDATE students SET status='approved' WHERE id=?");
        $stmt->bind_param("i",$id);
        $stmt->execute();
    }

    header("Location: students.php");
    exit();
}

// Delete student
if(isset($_GET['delete_id'])){

    $id = intval($_GET['delete_id']);

    if($id > 0){
        $stmt = $conn->prepare("DELETE FROM students WHERE id=?");
        $stmt->bind_param("i",$id);
        $stmt->execute();
    }

    header("Location: students.php");
    exit();
}

// Fetch students
$sql = "SELECT * FROM students ORDER BY id ASC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Students</title>

<style>

body{
font-family: Arial, sans-serif;
background:#f2f6fb;
margin:0;
padding:0;
}

.container{
width:70%;
margin:auto;
margin-top:50px;
background:white;
padding:25px;
border-radius:8px;
box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

h2{
text-align:center;
margin-bottom:20px;
color:#0f5c90;
}

table{
border-collapse:collapse;
width:100%;
font-size:14px;
}

table th, table td{
border:1px solid #ddd;
padding:8px;
text-align:center;
}

table th{
background:#0f5c90;
color:white;
}

table tr:nth-child(even){
background:#f9f9f9;
}

table tr:hover{
background:#eef5ff;
}

button{
padding:5px 10px;
font-size:13px;
border:none;
border-radius:4px;
cursor:pointer;
}

.approve{
background:#28a745;
color:white;
}

.delete{
background:#dc3545;
color:white;
}

.logout{
background:#0f5c90;
color:white;
padding:8px 15px;
margin-top:10px;
}

button:hover{
opacity:0.9;
}

</style>

</head>

<body>

<div class="container">

<h2>Registered Students</h2>

<table>

<tr>
<th>No</th>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Username</th>
<th>Status</th>
<th>Approve</th>
<th>Delete</th>
</tr>

<?php
$count = 1;

while($row = $result->fetch_assoc()){
?>

<tr>

<td><?php echo $count++; ?></td>

<td><?php echo $row['id']; ?></td>

<td><?php echo htmlspecialchars($row['name']); ?></td>

<td><?php echo htmlspecialchars($row['email']); ?></td>

<td><?php echo htmlspecialchars($row['username']); ?></td>

<td><?php echo htmlspecialchars($row['status']); ?></td>

<td>

<?php
if($row['status']=="pending"){
?>

<a href="students.php?approve_id=<?php echo $row['id']; ?>">
<button class="approve">Approve</button>
</a>

<?php
}else{
?>

<button disabled>Approved</button>

<?php
}
?>

</td>

<td>

<a href="students.php?delete_id=<?php echo $row['id']; ?>" onclick="return confirmDelete();">
<button class="delete">Delete</button>
</a>

</td>

</tr>

<?php
}
?>

</table>

<br>

<a href="Admin.php?logout=1">
<button class="logout">Logout</button>
</a>

</div>

</body>
</html>