<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SME - Login</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <?php
// Start the session
session_start();
if (isset($_SESSION['user_id']) && $_SESSION['user_id']) {
    header('Location: ../index.php');
}
else{
    $_SESSION['user_id'] = null; 
}
?>
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

</head>
<body>
  
  <div class="formsection">
    <form action="" method="post" id="loginForm">
        <small id="countdown"></small>
        <h2>Welcome back, <span>user!</span></h2>
        <input type="text" name="Username"  placeholder="Enter Username" id="username"/>      
        <input type="password" name="Password"  placeholder="Enter Password" id="password"/>
        <div>
            <input type="submit" value="Log in" name="Login" id="loginButton"/>
            <button class="cancel"><a href="../index.php">Cancel</a></button>
        </div>
        <small>Haven't Subscribe Yet? <a href="signup.php">Sign Up!</a></small>
    </form>
  </div>
  <div class="darklightbuttons">
    <button id="light"class="show"><i class="fa-solid fa-sun"></i></button>
    <button id="dark"><i class="fa-solid fa-moon"></i></button>
</div>
</body>
<script src="../assets/js/theme.js"></script>
<script src="../assets/js/login_attempts.js"></script>
</html>