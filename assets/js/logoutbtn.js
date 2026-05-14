$(document).ready(function () {
    $("#logoutt").click(function (e) { 
        e.preventDefault();
        var v=confirm("Are you sure you want to log out?");
        if (v) {
            document.location.assign('./actions/logout.php');
        }else { 
            return;
        }
    });
});