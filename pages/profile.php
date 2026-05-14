<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SME - Profile</title>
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
       <?php if (!isset($_SESSION['user_id']) && !$_SESSION['user_id']) {
        header('Location:../index.php');
        ?>

          <?php } 
          else{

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
            <?php }?>
          </button>
        </li>
      <label for="navcheck" class="menu"><i class="fa-solid fa-bars"></i></label>     
    </ul>
  </nav>
    <div class="dashboard">
      
      <div class="profile w-100">
        <h1>Welcome , <?php echo $_SESSION['username']?> !</h1>
      <hr>
      <div class="formsection" id="changeform">
        <form action="" method="post" id="changepfp">
          <div class="close" id="closeform"><i class="fa-solid fa-xmark"></i></div>
          <h1>Your Profile</h1>
          <input type="text" name="username" id="username" placeholder="Enter username">
          <input type="email" name="email" id="email" placeholder="Your email" disabled>
          <br>
          <div class='w-100'><button id="ChangeUsername" class='w-100'>Change <br> Username</button></div>
          <div class="big"><button id="delete" class='w-100'>Delete Account</button></div>          
      </form>
    </div>
    <div class="section">
      <div class="saved">
        <h2 class="w-100">Saved Posts</h2 >
        <div class="blog-card">
          <div class="content"><h1>Lorem ipsum dolor sit amet.</h1>
          <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Nemo tempora recusandae beatae iusto corporis quam et ut veniam unde non?</p></div>
          <div><button class="view">View</button>
          <button class="delete "><i class="fas fa-trash"></i></button></div>
        </div>
        <div class="blog-card">
          <div class="content"><h1>Lorem ipsum dolor sit amet.</h1>
          <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Nemo tempora recusandae beatae iusto corporis quam et ut veniam unde non?</p></div>
          <div><button class="view">View</button>
          <button class="delete "><i class="fas fa-trash"></i></button></div>
        </div>
        <div class="blog-card">
          <div class="content"><h1>Lorem ipsum dolor sit amet.</h1>
          <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Nemo tempora recusandae beatae iusto corporis quam et ut veniam unde non?</p></div>
          <div><button class="view">View</button>
          <button class="delete "><i class="fas fa-trash"></i></button></div>
        </div>
        <div class="blog-card">
          <div class="content"><h1>Lorem ipsum dolor sit amet.</h1>
          <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Nemo tempora recusandae beatae iusto corporis quam et ut veniam unde non?</p></div>
          <div><button class="view">View</button>
          <button class="delete "><i class="fas fa-trash"></i></button></div>
        </div>
        <div class="blog-card">
          <div class="content"><h1>Lorem ipsum dolor sit amet.</h1>
          <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Nemo tempora recusandae beatae iusto corporis quam et ut veniam unde non?</p></div>
          <div><button class="view">View</button>
          <button class="delete "><i class="fas fa-trash"></i></button></div>
        </div>
      </div>
      <div class="sidebar">
        <h2 class="text-center"> Search History</h2>
        <div class="searchhistory">Blah <button class="delete"><i class="fa-solid fa-xmark"></i></button></div>
        <div class="searchhistory">Blah <button class="delete"><i class="fa-solid fa-xmark"></i></button></div>
        <div class="searchhistory">Blah <button class="delete"><i class="fa-solid fa-xmark"></i></button></div>
        <div class="searchhistory">Blah <button class="delete"><i class="fa-solid fa-xmark"></i></button></div>
        <div class="searchhistory">Blah <button class="delete"><i class="fa-solid fa-xmark"></i></button></div>
      </div>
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
<script src="../assets/js/getsavedpost.js"></script>
<script src="../assets/js/theme.js"></script>
<script src="../assets/js/searchhistory.js"></script>
<script src="../assets/js/profile.js"></script>
<script src="../assets/js/logoutbtn.js"></script>
</html>