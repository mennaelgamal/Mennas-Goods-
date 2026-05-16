// login.js - Final Version
document.addEventListener('DOMContentLoaded', function() {
    if (!document.getElementById('loginForm')) return;

    const loginForm = document.getElementById('loginForm');
    const errorContainer = document.getElementById('login-error-container');

    loginForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        errorContainer.innerHTML = '';

        const email = document.getElementById('login-email').value.trim();
        const password = document.getElementById('login-password').value.trim();

        if (!email || !password) {
            showError('Please enter both email and password.', errorContainer);
            return;
        }

        try {
            const response = await fetch('login.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: new URLSearchParams({ email, password }),
                credentials: 'include'
            });

            const data = await response.json();

            if (data.success) {
                // Update client state
                localStorage.setItem('isLoggedIn', 'true');
                localStorage.setItem('userEmail', email);
                if (data.user_name) {
                    localStorage.setItem('userName', data.user_name);
                }

                // Immediately update navigation
                if (window.updateNavigation) {
                    window.updateNavigation(true);
                }

                // Redirect
                const redirectUrl = sessionStorage.getItem('redirectAfterLogin') || 'index.html';
                sessionStorage.removeItem('redirectAfterLogin');
                window.location.href = redirectUrl;
            } else {
                showError(data.message || 'Login failed. Please try again.', errorContainer);
            }
        } catch (error) {
            console.error('Login error:', error);
            showError('Network error. Please try again.', errorContainer);
        }
    });
});

function showError(message, container) {
    const div = document.createElement('div');
    div.className = 'error-message';
    div.textContent = message;
    container.appendChild(div);
}