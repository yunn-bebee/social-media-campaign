<?php
include("../actions/database/Dbconfig.php");

if(isset($_POST['Subscribe'])) {
  
    
    $firstname = $_POST['firstname'];
    $lastname = $_POST['surname'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $username = $firstname . " " . $lastname ;
    $query = "SELECT * FROM users WHERE email = '$email'";  
    $result1 = mysqli_query($conn, $query);
    $row = mysqli_fetch_array($result1);

    if ($row > 0) {
        echo "Email";
    } else {
        $sql = "INSERT INTO users (username ,first_name, surname, email, password) VALUES ('$username','$firstname', '$lastname', '$email', '$password' )";
        $result = mysqli_query($conn, $sql);

        if(!$result) {
            $error = mysqli_error($conn);
            echo "error";
        } else {
            echo "success";
        }

        mysqli_close($conn);
    }
}
?>
