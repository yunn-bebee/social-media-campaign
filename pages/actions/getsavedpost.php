<?php
include("../actions/database/Dbconfig.php");
session_start();


if (isset($_SESSION['user_id']) && !empty($_SESSION['user_id'])) {
    $userId = $_SESSION['user_id'];

   
    $sql = "SELECT content.title, content.content_text, content.content_id
            FROM user_posts
            INNER JOIN content ON user_posts.content_id = content.content_id
            WHERE user_posts.user_id = $userId";

    $result = mysqli_query($conn, $sql);

    $response = array('success' => false, 'savedPosts' => array());

    if ($result) {
        $response['success'] = true;

        while ($row = mysqli_fetch_assoc($result)) {
            $response['savedPosts'][] = $row;
        }
    }

    header('Content-Type: application/json');
    echo json_encode($response);
} else {

    $errorResponse = array('success' => false, 'message' => 'User not logged in');
    header('Content-Type: application/json');
    echo json_encode($errorResponse);
}

mysqli_close($conn);
?>
