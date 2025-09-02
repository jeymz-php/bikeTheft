document.addEventListener("DOMContentLoaded", function () {
    const loginForm = document.getElementById("login-form");
    const loginMessage = document.getElementById("login-message"); // Get existing message div

    loginForm.addEventListener("submit", function (event) {
        event.preventDefault(); // Prevent form from reloading

        let formData = new FormData(loginForm);

        loginMessage.style.display = "block"; // Show the message box
        loginMessage.innerHTML = "<p style='color: blue;'>⏳ Processing...</p>"; // Show loading

        fetch("process-in-login.php", {
            method: "POST",
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                loginMessage.style.color = "green";
                loginMessage.innerHTML = "" + data.message;

                // Redirect after delay
                setTimeout(() => {
                    if (data.role === "admin") {
                        window.location.href = "admin_dashboard.php";
                    } else {
                        window.location.href = "user_dashboard.php";
                    }
                }, 2000);
            } else {
                loginMessage.style.color = "red";
                loginMessage.innerHTML = "" + data.message;
            }
        })
        .catch(error => {
            console.error("Error:", error);
            loginMessage.style.color = "red";
            loginMessage.innerHTML = "❌ Something went wrong. Try again.";
        });
    });
});

/* Toggle Password Visibility */
function togglePassword(inputId, buttonId) {
    let passwordInput = document.getElementById(inputId);
    let toggleButton = document.getElementById(buttonId);

    if (passwordInput.type === "password") {
        passwordInput.type = "text";
        toggleButton.textContent = "Hide Password";
    } else {
        passwordInput.type = "password";
        toggleButton.textContent = "Show Password";
    }
}
