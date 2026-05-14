<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>SME - Home</title>
    <link rel="stylesheet" href="./assets/css/style.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    
    <script src="https://static.elfsight.com/platform/platform.js" data-use-service-core defer></script>
    <script type="module" src="https://unpkg.com/@splinetool/viewer@1.0.19/build/spline-viewer.js"></script>
    <script src="https://static.elfsight.com/platform/platform.js" data-use-service-core defer></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    </head>
    <script src="./assets/js/cursor.js"></script>
    <?php
// Start the session
session_start();

?>
<script>
  $(document).ready(function () {
    $("#logoutt").click(function (e) { 
        e.preventDefault();
        var v=confirm("Are you sure you want to log out?");
        if (v) {
            document.location.assign('./pages/actions/logout.php');
        }else { 
            return;
        }
    });
});
</script>
  <body>
    <nav>
      <ul class="nav-links">
        <li>
          <a href="#">
            <img src="assets/images/c7d8726bca114fb59019be9558040e61-removebg-preview.png" alt="" class="dark">
            <img src="assets/images/c7d8726bca114fb59019be9558040e61__1_-removebg-preview.png" alt="" class="light">
          </a>
        </li>
        <input type="checkbox" name="navcheck" id="navcheck" hidden>
        <li class="link-list" >
          <ul class="links">
            <li>
            <form action="./pages/search.php" method="get">
              <input type="text" name="s" placeholder="Search Anything"/>
              <button type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
            </form>
            </li>
            <li><a href="./pages/information.php">Info</a></li>
            <li class="dropdown">
              
              <label for="dropdown">Explore by topics  <i class="fa-solid fa-caret-down"></i><!--<i class="fa-solid fa-caret-up ">--></i></label>
              <input type="checkbox" name="dropdown" id="dropdown" hidden />
              <br>
              <ul class="dropdownitems">
                <li><a href="./pages/populars.php">Most Popular Social Media Apps</a></li>
                <li><a href="./pages/livestream.php">Livestreaming</a></li>
                <li><a href="./pages/parents.php">How Parents can help</a></li>
                <li><a href="./pages/legalguidance.php">Guidances</a></li>
              </ul>
            </li>
            <li><a href="./pages/contact.php">Contact us</a></li>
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
              <li><a href="./pages/profile.php">View Profile</a></li>
              <li><a href="./pages/logout.php" id="logoutt">Logout</a></li>
            </ul>
          <?php } 
          else{
            $_SESSION['user_id'] = null;
            ?><button class="sub" ><a href="./pages/signup.php">Subscribe</a></button>
         
            <?php }?>
          </button>
        </li>
        <label for="navcheck" class="menu"><i class="fa-solid fa-bars"></i></label>     
      </ul>
    </nav>
    <header>
      <div class="custom-cursor"></div>
      <div class="hero-text">
        <h1>SAFETY ONLINE</h1>
        <p class="header-subtitle">Empowering Teens to Navigate the Digital World Safely</p>
        <button class="hero-btn"><a href="./pages/information.php">Learn More</a></button>
      </div>
       
      <div class="img-container"><img src="./assets/images/5141092-removebg-preview.png" alt="Hero image"></div>
    </header>
    <section class="socials">
      <img src="./assets/images/instagram.png" alt="Instagram Image">
      <img src="./assets/images/snapchat.png" alt="snaapchat">
      <img src="./assets/images/tiktok.png" alt="tiktok ">
    </section>
    <section class="services index">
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
    <section class="staysafe text-center">
      <h1>How to stay safe online</h1>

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
                        <img src="./assets/images/3d-key.png" alt="">
                       <h2>Guard Your Codes</h2>
                       <p>Make your passwords super strong! Use a mix of funky words, numbers, and emojis for each account.</p>
                    </div>
                 </div>
                 <div class="slide slide_2">
                    <div class="slide-content">
                      <img src="./assets/images/locked.png" alt="">
                       <h2>Privacy is Your Power</h2>
                       <p>Keep your online world private! Set your social media to share only with your trusted squad</p>
                    </div>
                 </div>
                 <div class="slide slide_3">
                    <div class="slide-content">
                      <img src="./assets/images/cracking.png" alt="">
                       <h2>Spot the Fakes</h2>
                       <p>Don't fall for fishy emails! Stay sharp and avoid clicking on weird links asking for your deets.</p>
                    </div>
                 </div>
                 <div class="slide slide_4">
                    <div class="slide-content">
                      <img src="./assets/images/robotic-hand.png" alt="">
                       <h2>Be Tech Savvy</h2>
                       <p>Give your tech some love! Update your gadgets and apps regularly to stay one step ahead of the game.</p>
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
    </section>
    <spline-viewer loading-anim-type="spinner-small-dark" url="https://prod.spline.design/9UDzZKos7FkaUxPj/scene.splinecode"></spline-viewer>
    <section class="joinmembership">
      <img src="./assets/images/2150898633-removebg-preview.png" alt="">
      <p>Ready to hop on this exciting journey?Lets paint your social media experience with safety!</p>
      <div class="buttons"><button class="join"><a href="./pages/signup.php">Join Now</a></button>
      <button class="learn"><a href="./pages/information.php">Learn more</a></button></div>
    </section>
    <footer>
   <div class="elfsight-app-bddf03bb-fb7a-47a8-a1b1-b920ea827fde" data-elfsight-app-lazy></div>
    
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
          <li><a href="./pages/information.php">Information</a></li>
          <li><a href="./pages/parents.php">Parents</a></li>
          <li><a href="./pages/populars.php">Social Media</a></li>
          <li><a href="./pages/livestream.php">Livestreaming</a></li>
          <li><a href="random.txt">Attributes</a></li>
  
      </ul>
    
    <small>&copy; All copyrights reserved by Yunn Thu Thu</small>
      
    </footer>
    <div class="darklightbuttons">
        <button id="light"class="show"><i class="fa-solid fa-sun"></i></button>
        <button id="dark"><i class="fa-solid fa-moon"></i></button>
    </div>
  </body>
  <script src="./assets/js/theme.js"></script>

</html>
