//add validations to the create account form
document.getElementById('create-account-form').addEventListener('submit', function(event) {
    let isValid = true;

    // Username validation
    const username = document.getElementById('username');
    const usernameError = document.getElementById('username-error');
    if (username.value.trim() === '') {
        usernameError.textContent = 'Username is required';
        isValid = false;
    } else {
        usernameError.textContent = '';
    }

    // Email validation
    const email = document.getElementById('email');
    const emailError = document.getElementById('email-error');
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailPattern.test(email.value)) {
        emailError.textContent = 'Please enter a valid email address';
        isValid = false;
    } else {
        emailError.textContent = '';
    }

    // Password validation
    const password = document.getElementById('password');
    const confirmPassword = document.getElementById('confirm');
    const passwordError = document.getElementById('password-error');
    const passwordPattern = /^(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}$/;

    if (!passwordPattern.test(password.value)) {
        passwordError.textContent = 'Password must be at least 8 characters long and contain at least one number, one uppercase letter, and one lowercase letter';
        isValid = false;
    } else if (password.value !== confirmPassword.value) {
        passwordError.textContent = 'Passwords do not match';
        isValid = false;
    } else {
        passwordError.textContent = '';
    }

    if (!isValid) {
        event.preventDefault();
    }
});
// Smooth scrolling for each section on navigation click
const links = document.querySelectorAll('nav ul li a');

links.forEach(link => {
    link.addEventListener('click', (e) => {
        e.preventDefault();
        const targetId = link.getAttribute('href').substring(1);
        const targetSection = document.getElementById(targetId);
        
        window.scrollTo({
            top: targetSection.offsetTop - 50, // Adjust for header
            behavior: 'smooth'
        });
    });
});
d