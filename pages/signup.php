<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>SME - Sign Up</title>
    <link rel="stylesheet" href="../assets/css/style.css" />
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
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
</head>

<body>
    
    <div class="formsection signup">
      <div class="form"> <div class="img"></div>
    <form action="" method="post" id="signup">
        <div class="msg"></div>
        <h3>SignUp Form</h3>
        <small>You can delete account in the profile section later.</small>
        <label for="">Full Name</label>
    <div class="namefield">   <input type="text" name="firstname" id="firstname" placeholder="First Name" />
        <input type="text" name="Surname" id="Surname" placeholder="Last Name"></div> 
        <label for="email">Email</label>    
        <input type="email" name="email" id="email" placeholder="Enter Email Address">
        <label for="password">Password</label>
        <input type="password" name="Password" id="Password" placeholder="Enter Password" />
        <input type="password" name="password2" id="password2" placeholder="Confirm Password" minlength="8" maxlength="16"/>
        <div id="captcha" class="g-recaptcha" data-sitekey="6Ld2ykQpAAAAAI5pjgf759Exy2EfJAY2LlUinieI "></div>
       <div class="check"> <input type="checkbox" name="termcheck" id="termcheck" />
       <label for="termcheck"><small>I agree with the <a href="terms.html">Terms and Condition</a> </small></label></div>
        <div>
            <input type="submit" value="Sign Up" name="Subscribe" id="Subscribe" />
           
            <button class="cancel"><a href="../index.php">Cancel</a></button>
        </div>
        <small>Already sign up? <a href="login.php">Log in</a></small>
    </form>
    </div>
    
</div> 
<div class="darklightbuttons">
    <button id="light"class="show"><i class="fa-solid fa-sun"></i></button>
    <button id="dark"><i class="fa-solid fa-moon"></i></button>
</div>
</body>
<script src="../assets/js/theme.js"></script>
<script src="../assets/js/formval.js"></script>
  </html>