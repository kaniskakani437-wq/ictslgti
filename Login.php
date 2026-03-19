<?php
session_start();

if(isset($_GET['logout'])){
    session_destroy();
    header("Location: Login.php");
    exit();
}

$admin_password = "1234";
$error = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $username = trim($_POST['username'] ?? "");
    $password = trim($_POST['password'] ?? "");

    if($username == "" || $password == ""){
        $error = "All fields are required.";
    }
    elseif(!preg_match("/^[a-zA-Z]+$/", $username)){
        $error = "Username must contain only letters.";
    }
    elseif($password === $admin_password){
        $_SESSION['username'] = $username;
        header("Location: Admin.php");
        exit();
    }
    else{
        $error = "Invalid credentials. Please try again.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Online Exam Management</title>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=Cormorant+Garamond:wght@600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>

<body>

<!-- Animated background layers -->
<div class="grid-overlay"></div>
<div class="particles">
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
</div>

<div class="wrapper">
  <div class="card">

    <!-- Header -->
    <div class="card-header">
      <div class="logo-wrap">
        <div class="logo-ring"></div>
        <div class="logo-icon">🎓</div>
      </div>
      <h1>Online Exam<br><span class="gold-text">Management</span></h1>
      <p>Sign in to access your dashboard</p>
    </div>

    <!-- Error -->
    <?php if($error): ?>
      <div class="error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <!-- Admin Login -->
    <div class="section-tag">🛡 Admin Access</div>

    <form method="POST" onsubmit="return validateLoginForm()">

      <div class="input-group">
        <div class="input-wrap">
          <input type="text"
                 name="username"
                 id="username"
                 placeholder="Enter username"
                 value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>"
                 autocomplete="off">
          <span class="input-icon">👤</span>
        </div>
      </div>

      <div class="input-group">
        <div class="input-wrap">
          <input type="password"
                 name="password"
                 id="password"
                 placeholder="Enter password"
                 autocomplete="off">
          <span class="input-icon">🔑</span>
        </div>
      </div>

      <button type="submit" class="btn btn-admin">
        Sign In as Admin
      </button>

    </form>

    <!-- Divider -->
    <div class="divider">or</div>

    <!-- Student Login -->
    <div class="section-tag">🎓 Student Access</div>

    <form action="Register.php" method="get">
      <button type="submit" class="btn btn-student">
        Continue as Student
      </button>
    </form>

    <!-- Footer -->
    <div class="card-footer">
      <span class="footer-dot"></span>
      Online Exam System &copy; 2026
      <span class="footer-dot"></span>
    </div>

  </div>
</div>

</body>
</html>

