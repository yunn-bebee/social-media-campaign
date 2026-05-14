<?php
include("../actions/database/Dbconfig.php");
session_start();

if(isset($_GET['updateSearchQuery']) && isset($_SESSION['user_id'])) {
    $_SESSION['searchQuery'] = $_GET['updateSearchQuery'];
    $type = $_GET['type'];
    $id = $_SESSION['user_id'];
    echo $id;
    $searchQuery = $_SESSION['searchQuery'];
    $insertSql = "INSERT INTO user_searches (user_id, type, search_query) VALUES ($id,'$type', '$searchQuery')";
    $result = mysqli_query($conn, $insertSql);
    if ($result) {
       echo "Success";
    } else {
       echo "Failed";
    }
    $_SESSION['searchQuery'] = null;
}
else{
   echo "Failed";
}
