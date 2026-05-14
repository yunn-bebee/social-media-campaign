<?php
include("../actions/database/Dbconfig.php");



if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (isset($_POST['blogId'])) {
        session_start();


        if (!isset($_SESSION['user_id'])) {
          
            echo 'nouser';
            exit(); 
        }

      
        $user_id = $_SESSION['user_id'];

        $blogId = filter_var($_POST['blogId'], FILTER_VALIDATE_INT);

        if ($blogId) {
            
            $sql ="INSERT INTO user_posts (user_id, content_id) VALUES ($user_id, $blogId)";
            $result = mysqli_query($conn, $sql);
            if($result){
            echo "success";
            }
            else {
                echo "notadded";
            }
        } else {
           
            echo "noblogid";
        }
    } else {

        echo 'noblogid';
    }
} else {
 
    echo "invalid";
}
?>
