document.addEventListener("DOMContentLoaded", function () {
    const signupForm = document.getElementById("signup-form");
    const messageBox = document.createElement("div");
    messageBox.id = "signup-message";
    signupForm.parentNode.insertBefore(messageBox, signupForm); // Insert message box above the form

    signupForm.addEventListener("submit", function (event) {
        event.preventDefault(); // Prevent default form submission

        let formData = new FormData(signupForm);
        console.log("Sending Form Data:", Object.fromEntries(formData.entries()));

        messageBox.innerHTML = "<p style='color: blue;'>Processing...</p>"; // Show loading state

        fetch("process-in-signup.php", {
            method: "POST",
            body: formData
        })
        .then(response => response.json()) // Expecting JSON response, not text
        .then(data => {
            if (data.success) {
                messageBox.innerHTML = `<p style="color: green;">${data.message}</p>`;
                
                // Hide the form after successful signup
                signupForm.style.display = "none";

                // Redirect to login after 5 seconds
                setTimeout(() => {
                    window.location.href = "index.php";
                }, 5000);
            } else {
                messageBox.innerHTML = `<p style="color: red;">${data.message}</p>`;
            }
        })
        .catch(error => {
            console.error("Error:", error);
            messageBox.innerHTML = "<p class='error-message'>❌ Something went wrong. Try again.</p>";
        });
    });
});
