<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SME - Information</title>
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
  <section class="infohr"><div class="txt text-center"><h1>Our Information</h1>About Social Media Campaign Ltd</div></section>
  <section class="services">
    <h3 class="text-center">What we do?</h3>
 <div class="cards">
 
    <div class="card">
      <h3><i class="fa-solid fa-shield"></i></h3>
      <p>Teach teens to stay safe online</p>
    </div>
    <div class="card">
      <h3><i class="fa-solid fa-person-breastfeeding"></i></h3>
      <p>Educating parents to internet safety</p>
    </div>
    <div class="card">
      <h3><i class="fa-solid fa-headset"></i></h3>
      <p>Livestreaming Safety tips</p>
    </div>
    <div class="card">
      <h3><i class="fa-solid fa-bullhorn"></i></h3>
      <p>Raising cyberbullying awareness
      </p>
    </div>
  </div>
  </section>
  <section class="aims">
    <h1 class="text-center">Our Objective</h1>
    <p class="text-center">Welcome to Social Media Campaigns Ltd., where we are dedicated to promoting online safety and empowering teenagers in the digital world.</p>
    <div class="icontainer">
      <img src="../assets/images/pexels-pixabay-267403.jpg" alt="">
      <div class="text">
        <h2>Mission and Vision</h2>
        <p>Our mission is to provide valuable resources and information to teenagers, helping them navigate social media safely. Our vision is to create a positive and secure online environment for young individuals.</p>
      </div>
    </div>
  </section>
  <section class="joinmembership">
    <p>If you have any questions or would like to get in touch, feel free to reach out:</p>
    <div class="buttons"><button class="join"><a href="./contact.php">Send us message</a></button>
    <button class="learn"><a href="">Email us</a></button></div>
  </section>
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
<script src="../assets/js/logoutbtn.js"></script>
</html>