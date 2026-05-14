<?php

session_start();

include("../actions/database/Dbconfig.php");

if(isset($_POST['Login'])) {
    $username = $_POST['Username'];
    $password = $_POST['Password'];

    $username = mysqli_real_escape_string($conn, $username);
    $password = mysqli_real_escape_string($conn, $password);

    $query = "SELECT * FROM users WHERE username = '$username'";
    $result1 = mysqli_query($conn, $query);

    if (mysqli_num_rows($result1) == 0){
        echo "nouser";
    } else {
        $query = "SELECT * FROM users WHERE username = '$username' and password ='$password'" ;
        $result = mysqli_query($conn, $query);
        $data = mysqli_fetch_assoc($result);
        if (mysqli_num_rows($result) == 1) {
         
            $_SESSION['username'] = $username;
            $_SESSION['user_id'] = $data['user_id'];
            echo 'success';
        } else {
            echo 'failure';
        }
    }
}

mysqli_close($conn);

