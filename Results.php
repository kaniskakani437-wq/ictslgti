<?php
include "db.php";

// join students + results
$sql = "SELECT r.*, s.name, s.email
        FROM results r
        JOIN students s ON r.student_id = s.id
        ORDER BY r.exam_date DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Exam Results</title>

<style>

body{
font-family:'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;
background:#f0f2f5;
padding:20px;
}

.container{
width:900px;
margin:auto;
background:white;
padding:30px;
border-radius:10px;
box-shadow:0 0 10px #ccc;
}

table{
width:100%;
border-collapse:collapse;
}

th,td{
border:1px solid #ddd;
padding:10px;
text-align:center;
}

th{
background:#3498db;
color:white;
}

tr:nth-child(even){
background:#f9f9f9;
}

.score{
font-weight:bold;
color:green;
}

.average{
font-weight:bold;
color:orange;
}

.back{
display:inline-block;
margin-top:20px;
padding:10px 15px;
background:#3498db;
color:white;
text-decoration:none;
border-radius:5px;
}

</style>

</head>
<body>

<div class="container">

<h2>All Students Exam Results</h2>

<table>

<tr>
<th>NO</th>
<th>Name</th>
<th>Email</th>
<th>Exam Title</th>
<th>Marks</th>
<th>Date And Time</th>
</tr>

<?php

if($result->num_rows > 0){

$count = 1;

while($row = $result->fetch_assoc()){

$exam_title = $row['exam_title'];

/* total questions */
$q = $conn->query("SELECT COUNT(*) as total FROM exams WHERE title='$exam_title'");
$data = $q->fetch_assoc();

$total_questions = $data['total'];

$marks = $row['marks'];

/* average calculation */

if($total_questions > 0){

$average = ($marks / $total_questions) * 100;

}else{

$average = 0;

}

?>

<tr>

<td><?php echo $count++; ?></td>

<td><?php echo htmlspecialchars($row['name']); ?></td>

<td><?php echo htmlspecialchars($row['email']); ?></td>

<td><?php echo htmlspecialchars($row['exam_title'] ?? ''); ?></td>

<td class="score"><?php echo $marks; ?></td>

<td class="date"><?php echo $row['exam_date']; ?></td>

</tr>

<?php
}

}else{

echo "<tr><td colspan='7'>No Results Found</td></tr>";

}

?>

</table>

<a href="Admin.php" class="back">Back </a>

</div>

</body>
</html>