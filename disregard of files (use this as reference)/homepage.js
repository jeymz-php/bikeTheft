// Function to scroll smoothly to the top
function scrollToTop() {
    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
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
    signupModal.classList.add('dim-background'); // Dim the signup modal
}

// ✅ Open Privacy Policy Modal ABOVE Signup Modal
function openPrivacyModal() {
    privacyModal.style.display = 'block';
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

/* -----------------------------------
   ✅ PASSWORD FUNCTIONALITIES (Added)
-------------------------------------*/
const signupForm = document.getElementById('signup-form');
const passwordInput = document.getElementById('password');
const confirmPasswordInput = document.getElementById('confirm-password');
const strengthBar = document.getElementById('strength-bar');
const strengthText = document.getElementById('strength-text');
const termsCheckbox = document.getElementById('terms-checkbox');

// ✅ Toggle Show/Hide Password
function togglePassword(fieldId) {
    const field = document.getElementById(fieldId);
    if (field.type === 'password') {
        field.type = 'text';
    } else {
        field.type = 'password';
    }
}

/* -----------------------------------
   ✅ PASSWORD STRENGTH CHECKER
-------------------------------------*/
passwordInput.addEventListener('input', () => {
    const value = passwordInput.value;
    let strength = 0;

    if (value.length >= 8) strength++;
    if (value.match(/[A-Z]/)) strength++;
    if (value.match(/[0-9]/)) strength++;
    if (value.match(/[@$!%*?&]/)) strength++;

    // Update Strength Bar and Text
    if (strength === 0) {
        strengthBar.style.width = '0%';
        strengthBar.style.backgroundColor = '#ddd';
        strengthText.innerText = '';
    }
    if (strength === 1) {
        strengthBar.style.width = '33%';
        strengthBar.style.backgroundColor = 'red';
        strengthText.innerText = 'Weak';
    }
    if (strength === 2) {
        strengthBar.style.width = '66%';
        strengthBar.style.backgroundColor = 'orange';
        strengthText.innerText = 'Medium';
    }
    if (strength === 3 || strength === 4) {
        strengthBar.style.width = '100%';
        strengthBar.style.backgroundColor = 'green';
        strengthText.innerText = 'Strong';
    }
});

/* -----------------------------------
   ✅ SIGNUP FORM SUBMISSION VALIDATION
-------------------------------------*/
signupForm.addEventListener('submit', function(e) {
    e.preventDefault();

    // ✅ Check if Passwords Match
    if (passwordInput.value !== confirmPasswordInput.value) {
        alert('❌ Passwords do not match!');
        return;
    }

    // ✅ Check if Terms and Privacy Checkbox is Checked
    if (!termsCheckbox.checked) {
        alert('⚠️ You must agree to the Terms of Service and Privacy Policy.');
        return;
    }

    // ✅ Success Message
    alert('✅ Registration successful!');
    signupForm.reset();
    modalContainer.style.display = 'none';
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
