$(document).ready(function() {
    var loginAttempts = 0;
    var lockoutTime = localStorage.getItem('lockoutTime') ;
    disableLoginButton(lockoutTime,loginAttempts);
    
   
    function disableLoginButton(lockoutTime, loginAttempts) {
        if (!lockoutTime && loginAttempts>2){
            lockoutTime = 600;
        }
        else if (!lockoutTime){
            return;
        }
        $('#loginButton').prop('disabled', true).css({'background-color': 'var(--transparent-dark-color' , 'color': 'var(--text-color)' }); 
        // Set a lockout timer
        var countdownInterval = setInterval(function() {
            loginAttempts = 0; 
            var minutes = Math.floor(lockoutTime / 60);
            var seconds = lockoutTime % 60;
           var m = String(minutes).padStart(2, '0');
           var  s = String(seconds).padStart(2, '0');
            $('#countdown').text("Button locked, try again in "+m +" : "+ s );

            lockoutTime--;

            localStorage.setItem('lockoutTime', lockoutTime);

            if (lockoutTime < 0) {
                clearInterval(countdownInterval);
                
                $('#loginButton').prop('disabled', false).css({'background-color': '', 'color': ''}); 
               
                $('#countdown').text(''); 
                localStorage.removeItem('lockoutTime'); 
                loginAttempts = 0; 
                return;
            }
        }, 1000); }

    $('#loginForm').on('submit', function(e) {
        e.preventDefault();

        var username = $('#username').val();
        var password = $('#password').val();

        $.ajax({
            url: 'actions/loginfunction.php', 
            type: 'POST',
            data: {
                Username: username,
                Password: password,
                Login: 'submit'
            },
            success: function(response) {
                console.log(response);

                if (response.trim() === 'success') {
                    alert(username + ', login successful');
                    document.location.href = 'populars.php'; 
                } else if (response.trim() === 'nouser') {
                    var y =confirm('Username not found! Please register!');
                    if(y){
                        document.location.assign('signup.php');
                    }
                    else{
                        return;
                    }
                } else if (response.trim() === 'failure') {
                    // Increment login attempts
                    loginAttempts++;

                    // Check if login attempts exceed 3
                    if (loginAttempts >= 3) {
                        disableLoginButton(lockoutTime, loginAttempts);
                        alert('Too many login attempts. Please try again after 1 minute.');
                    } else {
                        alert('Incorrect password. Please try again.');
                    }
                }
            },
            error: function() {
                console.log('Error in AJAX request');
            }
        });
    });
});
