<?php
include("../actions/database/Dbconfig.php");
session_start();

if(isset($_GET['getSocials']) && $_GET["getSocials"]=="fetch"){

if (isset($_GET['search_query']) && $_GET['search']=="fetch") {
    $searchQuery = mysqli_real_escape_string($conn, $_GET['search_query']);
    $_SESSION['searchQuery'] = $searchQuery;
    $sql = "SELECT * FROM content WHERE type = 'popular social media' AND (title LIKE '%$searchQuery%' OR content_text LIKE '%$searchQuery%') ORDER BY created_at DESC";
    
} else {
    $sql = "SELECT * FROM content WHERE type = 'popular social media' ORDER BY created_at DESC";
}

}
 if(isset($_GET['getbyid']) && $_GET["getbyid"]=="fetch" ){
   
$sql = "SELECT * FROM content Where content_id = " . $_GET['blogid'] . " ORDER BY created_at DESC";
}
if(isset($_GET['parents']) && $_GET['parents']=='fetch'){
    if (isset($_GET['search_query']) && $_GET['searchparents']=="fetch") {
        $searchQuery = mysqli_real_escape_string($conn, $_GET['search_query']);
        $sql = "SELECT * FROM content WHERE type = 'parents' AND (title LIKE '%$searchQuery%' OR content_text LIKE '%$searchQuery%') ORDER BY created_at DESC";
    } else {
        $sql = "SELECT * FROM content WHERE type = 'parents' ORDER BY created_at DESC";
    }
}
if(isset($_GET['main'])&& $_GET['main']=='fetch' && $_GET['main']){
    $searchQuery = mysqli_real_escape_string($conn, $_GET['search_query']);
    $sql = "SELECT * FROM content WHERE title LIKE '%$searchQuery%' OR content_text LIKE '%$searchQuery%' ORDER BY created_at DESC";
}
if(!$sql==""){
$result = mysqli_query($conn, $sql);
}
$blogs = array();
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $blogs[] = $row;
    }
} 



header('Content-Type: application/json');
echo json_encode($blogs);

mysqli_close($conn);
?>