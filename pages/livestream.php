<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SME - Livestreaming</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <?php
// Start the session
 session_start();
?>
   </head>
<body>
<nav>
    <ul class="nav-links">
      <li>
      <a href="../index.php">
            <img src="../assets/images/c7d8726bca114fb59019be9558040e61-removebg-preview.png" alt="" class="dark">
            <img src="../assets/images/c7d8726bca114fb59019be9558040e61__1_-removebg-preview.png" alt="" class="light">
          </a>
      </li>
      <input type="checkbox" name="navcheck" id="navcheck" hidden>
      <li class="link-list" >
        <ul class="links">
          <li>
              <form action="./search.php" method="get">
              <input type="text" name="s" placeholder="Search Anything"/>
              <button type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
            </form>
          </li>
          <li><a href="information.php">Info</a></li>
          <li class="dropdown">
            
            <label for="dropdown">Explore by topics  <i class="fa-solid fa-caret-down"></i><!--<i class="fa-solid fa-caret-up ">--></i></label>
            <input type="checkbox" name="dropdown" id="dropdown" hidden />
            <br>
            <ul class="dropdownitems">
              <li><a href="populars.php">Most Popular Social Media Apps</a></li>
              <li><a href="livestream.php">Livestreaming</a></li>
              <li><a href="parents.php">How Parents can help</a></li>
              <li><a href="legalguidance.php">Legislation and Guidances</a></li>
            </ul>
          </li>
          <li><a href="contact.php">Contact us</a></li>
        </ul>
      </li>
      <li>
       <?php if (isset($_SESSION['user_id']) && $_SESSION['user_id']) {
           ?> 
           <button class="username" >
           <?php echo $_SESSION['username']?>
            <label for="login"><i class="fa-solid fa-caret-down"></i><!--<i class="fa-solid fa-caret-up ">--></i></label>
            <input type="checkbox" name="login" id="login" hidden />
            <br>
            <ul class="dropdownuser">
              <li><a href="./profile.php">View Profile</a></li>
              <li><a href="./actions/logout.php" id="logoutt">Logout</a></li>
            </ul>
            
          </button>
          <?php } 
          else{
             $_SESSION['user_id'] = null;
             ?>
             <button class="sub" ><a href="./signup.php">Subscribe</a></button>
          <?php }?>
        </li>
      <label for="navcheck" class="menu"><i class="fa-solid fa-bars"></i></label>     
    </ul>
  </nav>
    <div class="livestream-hr">
        <h1>What is Livestreaming</h1>
        <p>An Audio and Video which is broadcasted on live on the internet</p>
    </div>
    <div class="harmsls">
        <h1>Harm caused by livestreaming</h1>
        <div class="harm">cyberbullying and cyberstalking</div>
        <div class="harm">online sexual abuse</div>
        <div class="harm">terrorist content</div>
        <div class="harm">self harm and sucide content </div>

    </div>
    <div class="managingriskls">
    <h1>Managing risk caused by livestreaming!</h1>
    <div class="slider">
      <input type="radio" name="slider" id="slide1" checked>
      <input type="radio" name="slider" id="slide2">
      <input type="radio" name="slider" id="slide3">
      <input type="radio" name="slider" id="slide4">
      <div id="slides">
         <div id="overflow">
            <div class="inner">
               <div class="slide slide_1">
                  <div class="slide-content">
                     <h2>Know your users</h2>
                     <p>Understanding your audience is crucial. Be aware of your viewers' demographics, interests, and behaviors to tailor your content accordingly.</p>
                  </div>
               </div>
               <div class="slide slide_2">
                  <div class="slide-content">
                     <h2>Protect children with appropiate functionality</h2>
                     <p>Given the potential risks, implement features and settings to protect underage viewers. Use age restrictions, content filters, and moderation tools to ensure that your livestream is suitable for all audiences, especially minors.</p>
                  </div>
               </div>
               <div class="slide slide_3">
                  <div class="slide-content">
                     <h2>set safety settings to high by default</h2>
                     <p>Make safety a priority by configuring your livestreaming platform's settings to high safety levels by default. This includes privacy settings, comment moderation, and other features that enhance the security of your livestream content.</p>
                  </div>
               </div>
               <div class="slide slide_4">
                  <div class="slide-content">
                     <h2>Knowing how to report harmful content or behaviour</h2>
                     <p>Empower your community by educating them on how to report any harmful content or behavior. Establish clear reporting mechanisms, and encourage users to report any inappropriate or unsafe activities during your livestreams.</p>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <div id="controls">
         <label for="slide1"></label>
         <label for="slide2"></label>
         <label for="slide3"></label>
         <label for="slide4"></label>
      </div>
      <div id="bullets">
         <label for="slide1"></label>
         <label for="slide2"></label>
         <label for="slide3"></label>
         <label for="slide4"></label>
      </div>
   </div>
    </div>
    <footer>
    
    <img src="../assets/images/c7d8726bca114fb59019be9558040e61-removebg-preview.png" alt="" class = "dark">
    <img src="../assets/images/c7d8726bca114fb59019be9558040e61__1_-removebg-preview.png" alt="" class="light">
 
      <p>You are here at <span>Home</span> Page</p>
    <ul class="social-icons">
      <li><a href=""><i class="fa-brands fa-facebook"></i></a></li>
      <li><a href=""><i class="fa-brands fa-instagram"></i></a></li>
      <li><a href=""><i class="fa-brands fa-x-twitter"></i></a></li>
      <li><a href=""><i class="fa-brands fa-tiktok"></i></a></li>

    </ul>

    <ul class="links">
    
        <h5 class="text-center">Check Out</h5>
        <li><a href="./information.php">Information</a></li>
        <li><a href="./parents.php">Parents</a></li>
        <li><a href="./populars.php">Social Media</a></li>
        <li><a href="./livestream.php">Livestreaming</a></li>
        <li><a href="../random.txt">Attributes</a></li>
  

    </ul>
    <small>&copy; All copyrights reserved by Yunn Thu Thu</small>
  </footer>
    <div class="darklightbuttons">
      <button id="light"class="show"><i class="fa-solid fa-sun"></i></button>
      <button id="dark"><i class="fa-solid fa-moon"></i></button>
  </div>
</body>
<script src="../assets/js/theme.js"></script>
<script src="../assets/js/logoutbtn.js"></script>
</html>