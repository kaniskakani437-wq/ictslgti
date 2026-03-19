<?php
include "db.php";
session_start();

$msg = "";

// Initialize session for exam questions
if(!isset($_SESSION['exam_questions'])){
    $_SESSION['exam_questions'] = [];
}


if(isset($_POST['delete_question'])){
    $index = $_POST['delete_index'];
    unset($_SESSION['exam_questions'][$index]);
    $_SESSION['exam_questions'] = array_values($_SESSION['exam_questions']);
    $msg = "Question deleted.";
}


if(isset($_POST['edit_question'])){
    $index = $_POST['edit_index'];
    $q = $_SESSION['exam_questions'][$index];
    
    // prefill form
    $_POST['title'] = $q['title'];
    $_POST['question'] = $q['question'];
    $_POST['option1'] = $q['option1'];
    $_POST['option2'] = $q['option2'];
    $_POST['option3'] = $q['option3'];
    $_POST['option4'] = $q['option4'];
    $_POST['correct'] = $q['correct'];
    
    unset($_SESSION['exam_questions'][$index]);
    $_SESSION['exam_questions'] = array_values($_SESSION['exam_questions']);
    
    $msg = "Edit the question and click Next Question.";
}

// NEXT QUESTION
if(isset($_POST['next_question'])){

    $question_data = [
        'title' => $_POST['title'],
        'question' => $_POST['question'],
        'option1' => $_POST['option1'],
        'option2' => $_POST['option2'],
        'option3' => $_POST['option3'],
        'option4' => $_POST['option4'],
        'correct' => $_POST['correct']
    ];

    $_SESSION['exam_questions'][] = $question_data;

    $msg = "Question added. Type next question.";

    // clear form
    $_POST = [];
}

// SUBMIT EXAM
if(isset($_POST['submit_exam'])){

    $question_data = [
        'title' => $_POST['title'],
        'question' => $_POST['question'],
        'option1' => $_POST['option1'],
        'option2' => $_POST['option2'],
        'option3' => $_POST['option3'],
        'option4' => $_POST['option4'],
        'correct' => $_POST['correct']
    ];

    $_SESSION['exam_questions'][] = $question_data;

    // insert all questions into DB
    foreach($_SESSION['exam_questions'] as $q){
        $sql = "INSERT INTO exams(title,question,option1,option2,option3,option4,correct_answer)
        VALUES(
            '{$q['title']}',
            '{$q['question']}',
            '{$q['option1']}',
            '{$q['option2']}',
            '{$q['option3']}',
            '{$q['option4']}',
            '{$q['correct']}'
        )";

        $conn->query($sql);
    }

    $_SESSION['exam_questions'] = [];

    header("Location: Admin.php");
    exit;
}

?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Create Exam</title>
<style>
body{
    font-family:Arial;
    background:#f4f6f9;
}
.container{
    width:700px;
    margin:40px auto;
    background:white;
    padding:20px;
    border-radius:8px;
    box-shadow:0 2px 10px rgba(0,0,0,0.1);
}
input,textarea{
    width:100%;
    padding:8px;
    margin:6px 0;
}
button{
    padding:10px 20px;
    background:#3498db;
    color:white;
    border:none;
    border-radius:5px;
    cursor:pointer;
    margin-right:10px;
}
button:hover{
    background:#2980b9;
}
.msg{
    color:green;
    font-weight:bold;
    margin-bottom:10px;
}
.previous-question{
    background:#f0f0f0;
    padding:10px;
    margin-bottom:10px;
    border-left:4px solid #3498db;
}
.previous-question form{
    display:inline-block;
}
</style>
</head>
<body>

<div class="container">

<h2>Create New Exam</h2>

<?php if($msg!=""){ echo "<div class='msg'>$msg</div>"; } ?>

<?php if(count($_SESSION['exam_questions'])>0){
    echo "<h3>Previous Questions</h3>";
    foreach($_SESSION['exam_questions'] as $i=>$q){ ?>
        <div class="previous-question">
            <p><b>Title:</b> <?php echo $q['title']; ?></p>
            <p><b>Q<?php echo $i+1; ?>:</b> <?php echo $q['question']; ?></p>
            <p>1. <?php echo $q['option1']; ?></p>
            <p>2. <?php echo $q['option2']; ?></p>
            <p>3. <?php echo $q['option3']; ?></p>
            <p>4. <?php echo $q['option4']; ?></p>
            <p><b>Correct:</b> <?php echo $q['correct']; ?></p>

            <form method="POST">
                <input type="hidden" name="edit_index" value="<?php echo $i; ?>">
                <button type="submit" name="edit_question">Edit</button>
            </form>
            <form method="POST">
                <input type="hidden" name="delete_index" value="<?php echo $i; ?>">
                <button type="submit" name="delete_question">Delete</button>
            </form>
        </div>
<?php } } ?>

<form method="POST" onsubmit="return validateExamForm()">

<label>Exam Title</label>
<input type="text" name="title" required value="<?php echo $_POST['title'] ?? ''; ?>">

<label>Question</label>
<textarea name="question" required><?php echo $_POST['question'] ?? ''; ?></textarea>

<label>Option 1</label>
<input type="text" name="option1" required value="<?php echo $_POST['option1'] ?? ''; ?>">

<label>Option 2</label>
<input type="text" name="option2" required value="<?php echo $_POST['option2'] ?? ''; ?>">

<label>Option 3</label>
<input type="text" name="option3" required value="<?php echo $_POST['option3'] ?? ''; ?>">

<label>Option 4</label>
<input type="text" name="option4" required value="<?php echo $_POST['option4'] ?? ''; ?>">

<label>Correct Answer (1-4)</label>
<input type="number" name="correct" min="1" max="4" required value="<?php echo $_POST['correct'] ?? ''; ?>">

<label>Marks for this Question</label>
<input type="number" name="marks" min="1" required value="<?php echo $_POST['marks'] ?? ''; ?>">

<br><br>

<button type="submit" name="next_question">Next Question</button>
<button type="submit" name="submit_exam">Submit Exam</button>
</form>

<br>
<form action="Admin.php" method="get">
    <button type="submit" style="background:#2980b9;">Back</button>
</form>

</div>

</body>
</html>