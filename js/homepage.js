// Function to scroll smoothly to the top
function scrollToTop() {
    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
}

function toggleMenu() {
    document.getElementById("nav-menu").classList.toggle("show");
}

// Show/Hide Back to Top button
const backToTopButton = document.getElementById('back-to-top');

window.addEventListener('scroll', function() {
    if (window.scrollY > 400) {
        backToTopButton.style.display = 'block';
    } else {
        backToTopButton.style.display = 'none';
    }
});

document.addEventListener("DOMContentLoaded", function () {
    // Mobile menu toggle
    document.querySelector(".menu-toggle").addEventListener("click", function () {
        document.getElementById("nav-menu").classList.toggle("show");
    });
});

function scrollToAbout() {
    document.getElementById("about").scrollIntoView({ behavior: "smooth" });
}

// Modal Management
const modalContainer = document.getElementById('modal-container');
const loginModal = document.getElementById('login-modal');
const signupModal = document.getElementById('signup-modal');
const forgotModal = document.getElementById('forgot-modal');
const termsModal = document.getElementById('terms-modal');
const privacyModal = document.getElementById('privacy-modal');

function openModal(type) {
    modalContainer.style.display = 'flex';

    if (type === 'login') {
        loginModal.style.display = 'block';
        signupModal.style.display = 'none';
        forgotModal.style.display = 'none';
        termsModal.style.display = 'none';
        privacyModal.style.display = 'none';
    } else if (type === 'signup') {
        signupModal.style.display = 'block';
        loginModal.style.display = 'none';
        forgotModal.style.display = 'none';
        termsModal.style.display = 'none';
        privacyModal.style.display = 'none';
    }
}

function switchModal(type) {
    if (type === 'login') {
        loginModal.style.display = 'block';
        signupModal.style.display = 'none';
        forgotModal.style.display = 'none';
    } else if (type === 'signup') {
        signupModal.style.display = 'block';
        loginModal.style.display = 'none';
        forgotModal.style.display = 'none';
    } else if (type === 'forgot') {
        forgotModal.style.display = 'block';
        loginModal.style.display = 'none';
        signupModal.style.display = 'none';
    }
}

// ✅ Open Terms of Service Modal ABOVE Signup Modal
function openTermsModal() {
    termsModal.style.display = 'block';
    termsModal.style.zIndex = '10001'; // Higher z-index to appear on top
    signupModal.style.zIndex = '10000'; // Ensure Signup modal is below Terms modal
    signupModal.classList.add('dim-background'); // Dim the signup modal
}

// ✅ Open Privacy Policy Modal ABOVE Signup Modal
function openPrivacyModal() {
    privacyModal.style.display = 'block';
    privacyModal.style.zIndex = '10000'; // Ensure it appears on top
    signupModal.classList.add('dim-background'); // Dim the signup modal
}

// ✅ Close Terms/Privacy modal and bring back Signup modal
function backToSignup(type) {
    if (type === 'terms') {
        termsModal.style.display = 'none';
    } else if (type === 'privacy') {
        privacyModal.style.display = 'none';
    }

    // Remove the dim effect from the signup modal
    signupModal.classList.remove('dim-background');
    signupModal.style.zIndex = '10000'; // Reset z-index of Signup modal
}

// Close all modals if clicking outside
window.onclick = function(event) {
    if (event.target == modalContainer) {
        modalContainer.style.display = 'none';
        loginModal.style.display = 'none';
        signupModal.style.display = 'none';
        forgotModal.style.display = 'none';
        termsModal.style.display = 'none';
        privacyModal.style.display = 'none';

        // Reset any dimmed modal background
        signupModal.classList.remove('dim-background');
    }
}

/* -----------------------------------
   ✅ PASSWORD FUNCTIONALITIES (Updated)
------------------------------------- */
const signupForm = document.getElementById('signup-form');
const passwordInput = document.getElementById('password');
const confirmPasswordInput = document.getElementById('confirm-password');
const strengthBar = document.getElementById('strength-bar');
const strengthText = document.getElementById('strength-text');
const termsCheckbox = document.getElementById('terms-checkbox');
const togglePasswordBtn = document.getElementById('toggle-password');

// ✅ Toggle Show/Hide Password (Applied to both Password & Confirm Password)
function togglePasswords() {
    let password = passwordInput;
    let confirmPassword = confirmPasswordInput;

    if (password.type === 'password' || confirmPassword.type === 'password') {
        password.type = 'text';
        confirmPassword.type = 'text';
        togglePasswordBtn.textContent = 'Hide Password';
    } else {
        password.type = 'password';
        confirmPassword.type = 'password';
        togglePasswordBtn.textContent = 'Show Password';
    }
}

document.getElementById('password').addEventListener('input', function() {
    const password = this.value;
    const strengthBar = document.getElementById('strength-bar');
    const strengthLabel = document.getElementById('strength-label');
    const strengthMeter = this.closest('.password-container').querySelector('.password-strength');
    
    // Reset
    strengthBar.style.width = '0%';
    strengthLabel.textContent = '';
    strengthMeter.className = 'password-strength';
    
    if (password.length === 0) return;

    let strength = 0;
    
    // Strength criteria
    if (password.length >= 8) strength++;
    if (/[A-Z]/.test(password)) strength++;
    if (/[0-9]/.test(password)) strength++;
    if (/[@$!.%*?&]/.test(password)) strength++;

    // Update UI
    const levels = [
        { width: '25%', class: 'strength-weak', label: 'Weak' },
        { width: '50%', class: 'strength-medium', label: 'Medium' },
        { width: '75%', class: 'strength-good', label: 'Good' },
        { width: '100%', class: 'strength-strong', label: 'Strong' }
    ];
    
    const level = levels[Math.min(strength, levels.length - 1)];
    
    strengthBar.style.width = level.width;
    strengthMeter.classList.add(level.class);
    strengthLabel.textContent = level.label;
});

    /* -----------------------------------
       ✅ TERMS OF SERVICE AND PRIVACY POLICY MODAL
    -------------------------------------*/
    function openPolicyModal(type) {
        if (type === 'terms') {
            document.getElementById('terms-modal').style.display = 'block';
        }
        if (type === 'privacy') {
            document.getElementById('privacy-modal').style.display = 'block';
        }
    }

    function closePolicyModal(type) {
        if (type === 'terms') {
            document.getElementById('terms-modal').style.display = 'none';
        }
        if (type === 'privacy') {
            document.getElementById('privacy-modal').style.display = 'none';
        }
    }

    // Close modal function
    function closeModal(type) {
        if (type === 'terms') {
            termsModal.style.display = 'none';
        } else if (type === 'privacy') {
            privacyModal.style.display = 'none';
        }
        modalContainer.style.display = 'none';
    }

    // Close the modal if you click outside
    window.onclick = function(event) {
        if (event.target == modalContainer) {
            modalContainer.style.display = 'none';
        }
    }

    // Get the dark mode toggle checkbox and body element
    const darkModeToggle = document.getElementById('darkModeToggle');
    const body = document.body;

    // Check if the dark mode preference is already set in localStorage
    if (localStorage.getItem('darkMode') === 'enabled') {
        body.classList.add('dark-mode');
        darkModeToggle.checked = true;
    } else {
        body.classList.remove('dark-mode');
        darkModeToggle.checked = false;
    }

    // Event listener for dark mode toggle
    darkModeToggle.addEventListener('change', () => {
        if (darkModeToggle.checked) {
            body.classList.add('dark-mode');
            localStorage.setItem('darkMode', 'enabled');
        } else {
            body.classList.remove('dark-mode');
            localStorage.setItem('darkMode', 'disabled');
        }
    });

    document.getElementById('contactForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Get form data
        const formData = new FormData(this);
        
        // AJAX request
        fetch('contact_handler.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                // Show notification
                const notification = document.getElementById('notification');
                notification.textContent = data.message;
                notification.classList.add('notification-show');
                
                // Reset form
                this.reset();
                
                // Hide notification after 5 seconds
                setTimeout(() => {
                    notification.classList.remove('notification-show');
                }, 5000);
            } else {
                alert(data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('There was an error submitting your message. Please try again.');
        });
    });
