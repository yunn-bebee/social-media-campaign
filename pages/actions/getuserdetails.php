<?php
include("../actions/database/Dbconfig.php");
session_start();

if (isset($_SESSION['user_id']) && !empty($_SESSION['user_id'])) {
   
    $userId = $_SESSION['user_id'];
    $sql = "SELECT username, email FROM users WHERE user_id = $userId";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        $userData = mysqli_fetch_assoc($result);

        header('Content-Type: application/json');
        echo json_encode($userData);
    } else {

        header('HTTP/1.1 500 Internal Server Error');
        echo json_encode(array('error' => 'Error fetching user data'));
    }

    mysqli_close($conn);
} else {

    header('HTTP/1.1 401 Unauthorized');
    echo json_encode(array('error' => 'User not authenticated'));
}
