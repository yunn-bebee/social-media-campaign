
  $(document).ready(function() {
    $('#signup').on('submit', function(event) {
      event.preventDefault(); 
      console.log("here");
      const errormsg = $('.msg');
      const firstName = $('#firstname').val().trim();
      const lastName = $('#Surname').val().trim();
      const email = $('#email').val().trim();
      const password = $('#Password').val();
      const password2 = $('#password2').val();
      const termsCheck = $('input[name="termcheck"]').is(':checked');
      const username = firstName + " " + lastName;
      let response = grecaptcha.getResponse();
      $(".msg").removeClass(".errormsg");
      $(".msg").empty();
      if(firstName==''|| lastName==''||email==''|| password2==''||password==''){
        errormsg.text('All fields are required');
        $('.msg').addClass("errormsg");
        return;
      }
      if (password !== password2) {
        errormsg.text('Passwords do not match');
        $('.msg').addClass("errormsg");
        return;
    }

    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
        errormsg.text('Enter a valid email address');
        $('.msg').addClass("errormsg");
        return;
        
    }
   
    if (response.length == 0) {
        errormsg.text("Please verity you are not a robot!")
        $('.msg').addClass("errormsg");
        return;
    }


    if (!termsCheck) {
      errormsg.text('Please agree to the Terms and Conditions');
      $('.msg').addClass("errormsg");
      return;
  }
  $(".msg").removeClass(".errormsg");
      $.ajax({
        type: "POST",
        url: "actions/register.php", 
        data: {
          username: username,
          firstname: firstName,
          surname: lastName,
          email: email,
          password: password,
          Subscribe: 'Submit'
        },
        success: function(response) {
          console.log(response);
          console.log("here2");
          if (response.trim() === "Email") {
            alert("Email already registered");
            window.location.href = './login.php';
          }
          if (response.trim() === "error") {
            alert("Error: Please try again");
          }
          if (response.trim() === "success") {
            alert("Registration successful. Your username is " + username + ". You can change it back later.");
            window.location.href = './login.php';
            console.log("Registration successful");
          }
        },
        error: function(xhr, status, error) {
          console.error(error);
          console.log("Registration failed");
        }
      });
      console.log("here3");
    });
  });

