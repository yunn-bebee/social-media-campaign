<?php
include("../actions/database/Dbconfig.php");
if(isset($_POST['Contactbtn'])){
    $name = $_POST['name'];
    $email  = $_POST['email'];
    $text = $_POST['feedback'];
     $username = mysqli_real_escape_string($conn, $username);
     $password = mysqli_real_escape_string($conn, $password);
    $query = "Insert into feedback(name,email,feedback_text) values ('$name', '$email', '$text');";
    $result1 = mysqli_query($conn, $query);
    if(!$result1) {
        $error = mysqli_error($conn);
        echo "Error: ";
    } else {
        echo "success";
    }
    mysqli_close($conn);
}