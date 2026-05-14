<?php
session_start();

if(isset($_POST['ifusername']) && $_POST['ifusername'] == 'fetch'){
if(isset($_SESSION['username'])){
    echo "true";
}
else{
    echo "false";
}
}
if(isset($_POST['giveusername']) && $_POST['giveusername'] =='fetch'){
    echo $_SESSION['username'];
}
?>