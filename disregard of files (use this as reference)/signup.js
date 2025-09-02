document.addEventListener("DOMContentLoaded", function () {
    const signupForm = document.getElementById("signup-form");

    signupForm.addEventListener("submit", function (event) {
        event.preventDefault(); // Prevent default form submission

        let fullname = document.getElementById("fullname").value.trim();
        let username = document.getElementById("username").value.trim();
        let email = document.getElementById("email").value.trim();
        let contact = document.getElementById("contact").value.trim();
        let password = document.getElementById("password").value.trim();
        let confirmPassword = document.getElementById("confirm-password").value.trim();
        let termsChecked = document.getElementById("terms-checkbox").checked;
        let recaptchaResponse = grecaptcha.getResponse(); // Get reCAPTCHA response

        let messageBox = document.getElementById("signup-message");

        // Validate form fields
        if (!fullname || !username || !email || !contact || !password || !confirmPassword) {
            messageBox.innerHTML = "<p style='color: red;'>All fields are required.</p>";
            return;
        }

        if (password !== confirmPassword) {
            messageBox.innerHTML = "<p style='color: red;'>Passwords do not match.</p>";
            return;
        }

        if (!termsChecked) {
            messageBox.innerHTML = "<p style='color: red;'>You must agree to the Terms and Privacy Policy.</p>";
            return;
        }

        if (!recaptchaResponse) {
            messageBox.innerHTML = "<p style='color: red;'>Please complete the reCAPTCHA.</p>";
            return;
        }

        messageBox.innerHTML = "<p style='color: blue;'>Processing...</p>"; // Show loading state

        document.getElementById("signup-form").addEventListener("submit", function (event) {
            event.preventDefault(); // Prevent default form submission
        
            let form = this;
            let formData = new FormData(form);
        
            fetch("process-in-signup.php", {
                method: "POST",
                body: formData,
            })
            .then(response => response.json()) // Parse response as JSON
            .then(data => {
                let messageBox = document.getElementById("signup-message");
                if (data.success) {
                    messageBox.innerHTML = `<div class="success">${data.message}</div>`;
                    form.reset(); // Clear form if successful
                } else {
                    messageBox.innerHTML = `<div class="error">${data.message}</div>`;
                }
            })
            .catch(error => {
                console.error("Error:", error);
                document.getElementById("signup-message").innerHTML = `<div class="error">An unexpected error occurred.</div>`;
            });
        });
    });
});