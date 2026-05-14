<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SME - Guidiance and Regulations</title>
    <link rel="stylesheet" href="../assets/css/style.css">
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

  
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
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
    <div class="legal-section">
        <h1>Legislation and Guidance</h1>
        <div class="legal-aspects">
        <h2>Legislation Aspects</h2>
        <div class="card">
          <h3> Privacy laws for social media</h3>
          <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Corrupti dolor temporibus sed nobis minus, enim voluptatum nulla maiores natus. Magni beatae ullam temporibus accusantium maiores natus magnam necessitatibus nobis aliquid?</p>
        </div>
        <div class="card"><h3>Cyberbullying laws and consequences</h3>
          <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Tenetur blanditiis mollitia aspernatur doloremque corporis aliquid consectetur cum cumque laboriosam omnis facere laudantium nesciunt dolorem, reprehenderit repellendus ut, distinctio aperiam fugit?</p>
        </div>
        <div class="card"><h3>Age restrictions and parental consent</h3>
          <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Quos commodi iure modi explicabo sed tempora. Perspiciatis a itaque fugit? Voluptate fuga voluptatibus assumenda dicta aut asperiores expedita laborum sequi cum?</p></div>
        </div>
       
        

       
      
        <div class="faq">
          <h2>FAQs or Helpdesk</h2>
          <p>Frequently asked questions</p>
          
            <div class="question">
              <img src="../assets/images/cyber-security.png" alt="">
              <h3>What are my rights regarding data privacy on social media?</h3>
              <p>Your rights include the right to control how your personal data is collected, used, and shared on social media platforms. You can review privacy settings, limit data sharing, and request access or deletion of your information.</p>
            </div>
          
            <div class="question">
              <img src="../assets/images/identify.png" alt="">
              <h3>How can I report cyberbullying?</h3>
              <p>If you experience cyberbullying, you should immediately report it to the social media platform by using their reporting tools. Additionally, save evidence (screenshots, messages) and seek help from trusted adults or authorities.</p>
            </div>
          
            <div class="question">
              <img src="../assets/images/safety.png" alt="">
              <h3>What age restrictions apply to social media use?</h3>
              <p>Age restrictions vary among platforms, but many require users to be at least 13 years old to create accounts. Some platforms have higher age requirements. It's important to follow these rules to ensure a safe online experience.</p>
            </div>
          
            <div class="contact">
              <h3>Have Some Concerns or Need Some Help?</h3>
              <button><a href="./contact.php">Contact Us now!</a></button>
            </div>
          
        </div>
      </div>
      

      <div class="references">
        <h3>References and Additional Reading</h3>
        <ul>
          <li><a href="#">Link to Government Legal Resources</a></li>
          <li><a href="#">Official Data Protection Guidelines</a></li>
          <!-- Additional resources -->
        </ul>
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