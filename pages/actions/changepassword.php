<?php
include("../actions/database/Dbconfig.php");
session_start();

// Check if the user is logged in
if (isset($_SESSION['user_id']) && !empty($_SESSION['user_id'] && $_POST['currentPassword'])) {
    $userId = $_SESSION['user_id'];
    $currentPassword = mysqli_real_escape_string($conn, $_POST['currentPassword']);
    $newPassword = mysqli_real_escape_string($conn, $_POST['newPassword']);

    // Retrieve the current password from the database
    $sql = "SELECT password FROM users WHERE user_id = $userId";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        $row = mysqli_fetch_assoc($result);
        $dbpwd = $row['password'];

        if ($currentPassword === $dbpwd) {
          
            $updateSql = "UPDATE users SET password = '$newPassword' WHERE user_id = $userId";
            $updateResult = mysqli_query($conn, $updateSql);

            if ($updateResult) {
             
                echo json_encode(array('success' => true));
            } else {
               
                header('HTTP/1.1 500 Internal Server Error');
                echo json_encode(array('error' => 'Error updating password'));
            }
        } else {
          
            header('HTTP/1.1 401 Unauthorized');
            echo json_encode(array('error' => 'Incorrect current password'));
        }
    } else {
        
        header('HTTP/1.1 500 Internal Server Error');
        echo json_encode(array('error' => 'Error fetching current password'));
    }

    // Close the database connection
    mysqli_close($conn);
} else {
    // User is not logged in
    header('HTTP/1.1 401 Unauthorized');
    echo json_encode(array('error' => 'User not authenticated'));
}
?>
