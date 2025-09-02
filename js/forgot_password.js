document.getElementById('forgot-password-form').addEventListener('submit', function(e) {
    e.preventDefault(); // Prevent the default form submission
    
    let formData = new FormData(this);

    // Perform AJAX request to forgot_password.php
    fetch('forgot_password.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.text())
    .then(data => {
        // Display the response data (success or error)
        if (data.includes("An email with password reset instructions")) {
            // Success
            document.getElementById('forgot-modal').innerHTML = `
                <h2>Password Reset Request Sent</h2>
                <p>An email with password reset instructions has been sent. Please check your inbox or spam folder.</p>
            `;
            setTimeout(() => {
                location.reload();
            }, 5000);
        } else {
            // Error
            document.getElementById('forgot-modal').innerHTML = `
                <h2>Error</h2>
                <p>${data}</p>
            `;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        document.getElementById('forgot-modal').innerHTML = `
            <h2>Error</h2>
            <p>Something went wrong, please try again later.</p>
        `;
    });
});
