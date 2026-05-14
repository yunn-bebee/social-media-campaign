<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SME - View Post</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.4.2/css/fontawesome.min.css" integrity="sha384-BY+fdrpOd3gfeRvTSMT+VUZmA728cfF9Z2G42xpaRkUGu2i3DyzpTURDo5A6CaLK" crossorigin="anonymous">
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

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
  <div class="viewblog">
  <div class="blog-card">
   <div class="img"><img src="" alt=""></div> 
    <h3>Lorem ipsum, dolor sit amet0</h3>
    <p class="large">Lorem ipsum dolor sit amet consectetur, adipisicing elit. Velit id corporis fugiat ut eos tempore earum delectus doloribus rem aliquam ipsa sunt laborum eum aliquid minus incidunt, dolorum excepturi suscipit.</p>
    <small>Author name: ......  
    <span>Instagram</span></small>
    
      <button id="return" onclick="history.back();">Back</button>
    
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
<script src="../assets/js/fetchblog.js"></script>
<script src="../assets/js/logoutbtn.js"></script>
</html>