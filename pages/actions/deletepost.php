<?php

include("../actions/database/Dbconfig.php");

if (isset($_POST['content_id'])) {
    $contentId = $_POST['content_id'];

    $deleteSql = "DELETE FROM user_posts WHERE content_id = $contentId";
    $result = mysqli_query($conn, $deleteSql);

    if ($result) {
        $response = array('success' => true);
    } else {
       
        $response = array('success' => false);
    }
} else {

    $response = array('success' => false);
}


header('Content-Type: application/json');
echo json_encode($response);


mysqli_close($conn);

