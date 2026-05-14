<?php
include("../actions/database/Dbconfig.php");
session_start();

if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
    echo json_encode(['error' => 'User not logged in']);
    exit;
}

$userID = $_SESSION['user_id'];


$deleteQuery = "DELETE FROM users WHERE user_id = $userID";
$deleteResult = mysqli_query($conn, $deleteQuery);

if ($deleteResult) {

    $_SESSION = array();
    session_destroy();

    echo json_encode(['success' => true]);
} else {
    echo json_encode(['error' => 'Error deleting account']);
}

mysqli_close($conn);
?>
