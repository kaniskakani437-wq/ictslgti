<?php
include "db.php";
session_start();


if(!isset($_SESSION['student_id'])){
    header("Location: Take_exam.php");
    exit();
}

$exam_title = $_SESSION['exam_title'];

$result = $conn->query("SELECT * FROM exams WHERE title='$exam_title' ORDER BY id ASC");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Online Exam</title>

<style>

body{
    margin:0;
    padding:0;
    font-family: 'Segoe UI', sans-serif;
    background: white;
    min-height:100vh;
}

.container{
    width:700px;
    margin:40px auto;
    background:white;
    padding:30px;
    border-radius:15px;
    box-shadow:0 0 25px cyan;
    color:white;
}

/* title */

h2{
    text-align:center;
    color:Black;
    text-shadow:0 0 10px cyan;
}

/* student name */

.student{
    margin-bottom:15px;
    font-size:18px;
}

/* timer */

.timer{
    font-size:20px;
    color:Black;
    margin-bottom:20px;
    font-weight:bold;
}

/* question */

.question{
    font-size:20px;
    margin-top:20px;
    color:Black;
}

/* options */

.option{
    background:#1c1c1c;
    padding:10px;
    border-radius:8px;
    margin:8px 0;
    transition:0.3s;
}

.option:hover{
    background:#00ffff;
    color:black;
    transform:scale(1.05);
}

/* radio button */

input[type="radio"]{
    margin-right:10px;
}

/* submit button */

button{
    margin-top:20px;
    padding:12px 25px;
    background:linear-gradient(45deg,#00ffff,#00ff99);
    border:none;
    color:black;
    font-weight:bold;
    border-radius:8px;
    cursor:pointer;
    font-size:16px;
    box-shadow:0 0 15px cyan;
}

button:hover{
    transform:scale(1.1);
    box-shadow:0 0 25px cyan;
}

hr{
    border:1px solid #333;
}

</style>
</head>

<body>

<div class="container">

<h2>Online Exam</h2>

<p class="student">
Player: <?php echo $_SESSION['student_name']; ?>
</p>

<div class="timer">
⏳ Time Left: <span id="time">120</span> seconds
</div>

<form method="POST" action="check_exam.php">

<?php while($row = $result->fetch_assoc()){ ?>

<div class="question">
<?php echo $row['question']; ?>
</div>

<?php for($i=1;$i<=4;$i++){ ?>

<div class="option">
<input type="radio" name="answers[<?php echo $row['id']; ?>]" value="<?php echo $i; ?>" required>
<?php echo $row['option'.$i]; ?>
</div>

<?php } ?>

<hr>

<?php } ?>

<button type="submit">🚀 Submit Exam</button>

</form>

</div>

<script>

let time = 120;

let timer = setInterval(function(){

    time--;

    document.getElementById("time").innerHTML = time;

    if(time <= 0){

        clearInterval(timer);

        alert("⏰ Time Over!");

        document.querySelector("form").submit();

    }

},1000);

</script>

</body>
</html>