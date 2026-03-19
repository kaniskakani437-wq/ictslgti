<?php
include "db.php";
session_start();

$msg = "";


$exams_result = $conn->query("SELECT DISTINCT title FROM exams");

if(isset($_POST['username'])){
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $exam_title = trim($_POST['exam_title']); 

    $sql = "SELECT * FROM students 
            WHERE username='$username' 
            AND email='$email' 
            AND status='approved'";
    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) > 0){
        $row = mysqli_fetch_assoc($result);
        $student_id = $row['id'];

        
        $check = $conn->query("SELECT * FROM results WHERE student_id='$student_id' AND exam_title='$exam_title'");
        if($check->num_rows > 0){
            $msg = "You have already taken this exam!";
        } else {
            
            $_SESSION['student_id'] = $student_id;
            $_SESSION['student_name'] = $row['name'];
            $_SESSION['exam_title'] = $exam_title; 

            
            header("Location: exam_list.php");
            exit();
        }

    } else {
        $msg = "You are not approved by admin yet";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Take Exam</title>
<style>


@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap');


:root {
    --primary:         #16a34a;
    --primary-hover:   #15803d;
    --primary-glow:    rgba(22, 163, 74, 0.25);
    --primary-light:   #f0fdf4;

    --blue:            #2563eb;
    --blue-hover:      #1d4ed8;
    --blue-light:      #eff6ff;
    --blue-glow:       rgba(37, 99, 235, 0.25);

    --text-dark:       #0f172a;
    --text-mid:        #334155;
    --text-soft:       #64748b;
    --text-muted:      #94a3b8;

    --border:          #e2e8f0;
    --border-hover:    #cbd5e1;
    --border-focus-g:  #86efac;
    --border-focus-b:  #93c5fd;

    --bg:              #f1f5f9;
    --card:            #ffffff;

    --radius-card:     18px;
    --radius-input:    10px;
    --radius-btn:      10px;

    --shadow-card:     0 4px 6px -1px rgba(0,0,0,0.07),
                       0 20px 40px -8px rgba(0,0,0,0.10);
    --shadow-btn-g:    0 4px 16px var(--primary-glow);
    --shadow-btn-b:    0 4px 16px var(--blue-glow);
    --transition:      all 0.24s cubic-bezier(0.4, 0, 0.2, 1);
}

*, *::before, *::after {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}


body {
    font-family: 'Plus Jakarta Sans', sans-serif;
    background: var(--bg);
    min-height: 100vh;
    display: flex;
    align-items: flex-start;
    justify-content: center;

    
   
    background-size: 22px 22px;

    animation: pageIn 0.5s ease both;
}

@keyframes pageIn {
    from { opacity: 0; }
    to   { opacity: 1; }
}


.box {
    width: 420px;
    max-width: 94vw;
    margin: 72px auto 40px;
    background: var(--card);
    padding: 40px 40px 36px;
    border-radius: var(--radius-card);
    box-shadow: var(--shadow-card);
    border: 1px solid var(--border);
    position: relative;
    overflow: hidden;

    animation: boxRise 0.55s cubic-bezier(0.34, 1.45, 0.64, 1) 0.1s both;
}

@keyframes boxRise {
    from { opacity: 0; transform: translateY(28px) scale(0.97); }
    to   { opacity: 1; transform: translateY(0)   scale(1); }
}


.box::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 4px;
    background: linear-gradient(90deg, var(--primary), #4ade80, var(--blue));
    border-radius: var(--radius-card) var(--radius-card) 0 0;
}


.box h2,
.box h3 {
    font-size: 1.35rem;
    font-weight: 700;
    color: var(--text-dark);
    letter-spacing: -0.4px;
    margin-bottom: 24px;
    padding-top: 6px;
}


label {
    display: block;
    font-size: 12px;
    font-weight: 600;
    color: var(--text-soft);
    text-transform: uppercase;
    letter-spacing: 0.6px;
    margin-bottom: 5px;
}


input,
select {
    width: 100%;
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 14px;
    font-weight: 400;
    color: var(--text-dark);
    background: #f8fafc;
    border: 1.5px solid var(--border);
    border-radius: var(--radius-input);
    padding: 11px 14px;
    margin: 6px 0 18px;
    outline: none;
    transition: var(--transition);
    appearance: none;
    -webkit-appearance: none;
}


select {
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%2364748b' d='M6 8L1 3h10z'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 14px center;
    padding-right: 36px;
    cursor: pointer;
}

input::placeholder {
    color: var(--text-muted);
    font-weight: 300;
}

input:hover,
select:hover {
    border-color: var(--border-hover);
    background: #fff;
}

input:focus {
    border-color: var(--primary);
    background: var(--primary-light);
    box-shadow: 0 0 0 3px var(--primary-glow);
    transform: scale(1.01);
}

select:focus {
    border-color: var(--blue);
    background: var(--blue-light);
    box-shadow: 0 0 0 3px var(--blue-glow);
}


button[type="submit"],
button.submit-btn,
button:not(.back-btn) {
    width: 100%;
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 14.5px;
    font-weight: 700;
    padding: 12px;
    margin-top: 4px;
    color: #fff;
    border: none;
    border-radius: var(--radius-btn);
    cursor: pointer;
    transition: var(--transition);
    letter-spacing: 0.2px;
    position: relative;
    overflow: hidden;

    background: linear-gradient(135deg, var(--primary) 0%, #22c55e 100%);
    box-shadow: var(--shadow-btn-g);
}

button[type="submit"]::after,
button.submit-btn::after {
    content: '';
    position: absolute;
    top: 0; left: -100%;
    width: 55%;
    height: 100%;
    background: linear-gradient(
        120deg,
        transparent,
        rgba(255,255,255,0.2),
        transparent
    );
    transition: left 0.4s ease;
}

button[type="submit"]:hover,
button.submit-btn:hover {
    background: linear-gradient(135deg, var(--primary-hover) 0%, #16a34a 100%);
    transform: translateY(-2px);
    box-shadow: 0 8px 24px var(--primary-glow);
}

button[type="submit"]:hover::after,
button.submit-btn:hover::after {
    left: 140%;
}

button[type="submit"]:active {
    transform: translateY(0) scale(0.98);
}

.back-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    margin-top: 14px;
    padding: 10px 20px;
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 13.5px;
    font-weight: 600;
    color: var(--blue);
    background: var(--blue-light);
    border: 1.5px solid #bfdbfe;
    border-radius: var(--radius-btn);
    text-decoration: none;
    transition: var(--transition);
    letter-spacing: 0.1px;
}

.back-btn:hover {
    background: var(--blue);
    color: #fff;
    border-color: var(--blue);
    transform: translateY(-2px);
    box-shadow: var(--shadow-btn-b);
}

.back-btn:active {
    transform: translateY(0) scale(0.97);
}


.divider {
    display: flex;
    align-items: center;
    gap: 10px;
    margin: 20px 0;
    color: var(--text-muted);
    font-size: 12px;
    font-weight: 500;
}

.divider::before,
.divider::after {
    content: '';
    flex: 1;
    height: 1px;
    background: var(--border);
}


.msg-success {
    background: #f0fdf4;
    border: 1px solid #bbf7d0;
    color: #166534;
    padding: 11px 14px;
    border-radius: 9px;
    font-size: 13.5px;
    font-weight: 600;
    margin-bottom: 16px;
    animation: fadeSlide 0.3s ease both;
}

.msg-error {
    background: #fef2f2;
    border: 1px solid #fecaca;
    color: #991b1b;
    padding: 11px 14px;
    border-radius: 9px;
    font-size: 13.5px;
    font-weight: 600;
    margin-bottom: 16px;
    animation: shake 0.4s ease both;
}

@keyframes fadeSlide {
    from { opacity: 0; transform: translateY(-8px); }
    to   { opacity: 1; transform: translateY(0); }
}

@keyframes shake {
    0%,100% { transform: translateX(0); }
    20%     { transform: translateX(-6px); }
    40%     { transform: translateX(5px); }
    60%     { transform: translateX(-4px); }
    80%     { transform: translateX(3px); }
}


@media (max-width: 480px) {
    .box {
        padding: 28px 20px 24px;
        margin: 32px auto;
    }
    .box h2, .box h3 { font-size: 1.2rem; }
}
</style>
</head>
<body>
<div class="box">
<h2>Take Exam - Enter Your Details</h2>

<form method="POST">
<input type="text" name="username" placeholder="Enter Username" required>
<input type="email" name="email" placeholder="Enter Email" required>

<select name="exam_title" required>
<option value=""> SELECT EXAM</option>
<?php
while($exam = $exams_result->fetch_assoc()){
    echo "<option value='".htmlspecialchars($exam['title'])."'>".htmlspecialchars($exam['title'])."</option>";
}
?>
</select>

<button type="submit">Start Exam</button>
</form>

<p style="color:red;"><?php echo $msg; ?></p>
<a href="Register.php" class="back-btn">Back </a>
</div>
</body>
</html>