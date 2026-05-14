$(document).ready(function (e) {

        e.preventDefault();
        open = true;
        console.log("Edit Profile Button Click");
        $.ajax({
            type: "GET",
            url: "./actions/getuserdetails.php", 
            success: function (userData) {
                console.log("User", userData);
                $("#username").val(userData.username);
                $("#email").val(userData.email);
    
                $("#changeform").show();
            },
            error: function (error) {
                console.log("Error fetching user data:", error);
                alert("Error fetching user data");
            }
        });
  


    $("#ChangeUsername").click(function (e) {
        e.preventDefault();
        var username = $("#username").val();

      
        $.ajax({
            type: "POST",
            url: "./actions/changeusername.php", 
            data: { username: username },
            success: function (response) {
                console.log(response);
                if (response.trim() =='success') {   
                    alert("Username changed successfully!");
                }  
            },
            error: function (error) {
                console.log("Error:", error);
            }
        });
    });

  

    $("#delete").click(function () {
        var v=confirm("Are you sure you want to log out?");
        if (v) {
         
        $.ajax({
            type: "POST",
            url: "./actions/deleteaccount.php", 
            success: function (response) {
               
                console.log(response);
              
            },
            error: function (error) {
                console.log("Error:", error);
            }
        });
        }else { 
        return;
        }  
    });

});