<?php
include("../actions/database/Dbconfig.php");
session_start();


if (isset($_SESSION['user_id']) && $_SESSION['user_id']) {
    
    $userId = $_SESSION['user_id'];
    $newUsername = mysqli_real_escape_string($conn, $_POST['username']);

    $updateSql = "UPDATE users SET username = '$newUsername' WHERE user_id = $userId";
    $updateResult = mysqli_query($conn, $updateSql);

    if ($updateResult) {
        $_SESSION['username'] = $newUsername;
       echo "success";
      
    } else {
 
        $response = array("error" => "Error updating username");
        echo json_encode($response);
    }
} else {

    $response = array("error" => "User not logged in");
    echo json_encode($response);
}

mysqli_close($conn);
?>
