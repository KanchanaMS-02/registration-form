$(document).ready(function() {

    $("#registrationForm").submit(function(event) {

        let name = $("#fullname").val().trim();
        let phone = $("#phone").val().trim();

        if (name.length < 3) {
            alert("Please enter a valid name (at least 3 characters).");
            event.preventDefault();
            return;
        }

        if (!/^[0-9]{10}$/.test(phone)) {
            alert("Please enter a valid 10-digit phone number.");
            event.preventDefault();
            return;
        }

        alert("Form validation successful!");
    });

});