<?php

include("../actions/database/Dbconfig.php");

session_start();

if(isset($_SESSION['user_id']) && $_SESSION['user_id']) {
    $userId = $_SESSION['user_id'];

    $sql = "SELECT * FROM user_searches WHERE user_id = $userId ORDER BY search_timestamp DESC ";
    $result = mysqli_query($conn, $sql);

  
    if(mysqli_num_rows($result) > 0) {
        while($row = mysqli_fetch_assoc($result)) {
            $searchQuery = $row['search_query'];
            echo '<div class="searchhistory" data-entry-id='.$row['search_id'].'><a herf="../search.php?s='.$searchQuery.'">' . $searchQuery . '</a><button class="delete" ><i class="fa-solid fa-xmark"></i></button></div>';
        }
    } else {
        echo '<p class="searchhistory">No search history available.</p>';
    }
} else {

    echo json_encode(array("error" => "User not logged in"));
}


mysqli_close($conn);

