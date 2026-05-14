<?php 
    $host="localhost:3307";
    $username="root";
    $password="";
    $database="social_media_campaigns";

    $conn=mysqli_connect($host,$username,$password,$database);

    if(!$conn){
        echo "mysqli_error($conn)";
    }
