$(document).ready(function () {
    $('#contact').on('submit', function(e) {
        e.preventDefault();
        const name = $('#name').val().trim();
        const email = $('#email').val().trim();
        const text = $('#text').val().trim();
        const termsCheck = $('input[name="termcheck"]').is(':checked');
        if(name==''||email==''||text==''){
            alert("All fields are required")
            return;
        }
        if (!termsCheck) {
           alert('Please agree to the Terms and Conditions');
            return;
        }
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email)) {
            alert('Enter a valid email address');
            return;
        }
        console.log(email);
         $.ajax({
            type: "Post",
            url: "actions/contact.php",
            data: {
                name: name,
                email: email,
                feedback: text,
                Contactbtn:'submit',
            },
            success: function (response) {
                console.log(response);
                if(response.trim() === "error") {
                    alert("error");
                }
                else if(response.trim() === "success"){
                    alert("Feedback sent successfully");
                }
            }
        });
    });
});