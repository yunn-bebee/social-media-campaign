<?php
include("../actions/database/Dbconfig.php");
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['entryId'])) {
    $entryId = mysqli_real_escape_string($conn, $_POST['entryId']);

    $deleteQuery = "DELETE FROM user_searches WHERE search_id = $entryId";
    $deleteResult = mysqli_query($conn, $deleteQuery);

    if ($deleteResult) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['error' => 'Error deleting search entry']);
    }
} else {
    echo json_encode(['error' => 'Invalid request']);
}

mysqli_close($conn);
?>
