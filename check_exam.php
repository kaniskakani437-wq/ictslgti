<?php
include "db.php";
session_start();

// ✅ Check student login
if(!isset($_SESSION['student_id'])){
    echo "Error: You must login first!";
    exit();
}

$student_id = $_SESSION['student_id'];

// ✅ Get exam title from session
if(!isset($_SESSION['exam_title'])){
    echo "Error: Exam not selected!";
    exit();
}

$exam_title = $_SESSION['exam_title'];
$score = 0;

if(isset($_POST['answers'])){
    $answers = $_POST['answers'];

    echo "<div class='container'>";
    echo "<h2>Exam Results - " . htmlspecialchars($exam_title) . "</h2>";

    foreach($answers as $exam_id => $selected){
        $res = $conn->query("SELECT * FROM exams WHERE id='$exam_id'");
        $row = $res->fetch_assoc();
        $correct = $row['correct_answer'];

        // count score
        if($selected == $correct) $score++;

        echo "<div class='question-box'>";
        echo "<p><strong>Question:</strong> " . htmlspecialchars($row['question']) . "</p>";

        for($i=1; $i<=4; $i++){
            $option = $row['option'.$i];
            $class = "";

            if($i == $selected && $i == $correct) $class = "correct";
            else if($i == $selected && $i != $correct) $class = "wrong";
            else if($i == $correct) $class = "correct";

            echo "<p class='$class'>Option $i: " . htmlspecialchars($option);

            if($i == $selected && $i == $correct) echo " ✅ Your answer";
            else if($i == $selected && $i != $correct) echo " ❌ Your answer";
            else if($i == $correct && $i != $selected) echo " ✅ Correct answer";

            echo "</p>";
        }

        echo "</div><hr>";
    }

    // Save result to DB
    $stmt = $conn->prepare("INSERT INTO results(student_id, exam_title, marks) VALUES (?, ?, ?)");
    $stmt->bind_param("isi", $student_id, $exam_title, $score);
    $stmt->execute();
    $stmt->close();

    echo "<div class='score-box'>Your Score: $score / ".count($answers)."</div>";
    echo "<a class='back' href='Take_exam.php'>⬅ Back</a>";
    echo "</div>";

} else {
    echo "Please select answers and submit the exam.";
}
?>

<style>
body{font-family:'Segoe UI', Tahoma, Geneva, Verdana,sans-serif;background:#f0f2f5;margin:0;padding:0;}
.container{max-width:750px;margin:50px auto;background:#fff;padding:30px;border-radius:12px;box-shadow:0 6px 20px rgba(0,0,0,0.1);}
h2{text-align:center;color:#2c3e50;margin-bottom:30px;}
.question-box{background:#fdfdfd;border-left:6px solid #1abc9c;padding:18px 20px;margin-bottom:20px;border-radius:8px;}
.correct{color:#27ae60;font-weight:600;}
.wrong{color:#e74c3c;font-weight:600;}
.score-box{text-align:center;background:#1abc9c;color:white;font-size:20px;font-weight:bold;padding:15px;border-radius:8px;margin-top:20px;}
a.back{display:inline-block;margin-top:25px;padding:12px 20px;background:#3498db;color:#fff;border-radius:6px;text-decoration:none;transition:0.3s;}
a.back:hover{background:#2980b9;}
</style>