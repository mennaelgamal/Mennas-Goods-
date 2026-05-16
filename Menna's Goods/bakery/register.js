document.addEventListener('DOMContentLoaded', function() {
    if (!document.getElementById('userForm')) return;

    if (localStorage.getItem('userEmail')) {
        window.location.replace('index.html');
        return;
    }

    const form = document.getElementById('userForm');
    const errorContainer = document.getElementById('error-container');
    const submitBtn = document.getElementById('submitBtn');

    form.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const email = document.getElementById('email').value.trim();
        const name = document.getElementById('name').value.trim();
        const password = document.getElementById('password').value.trim();
        
        errorContainer.innerHTML = '';
        errorContainer.style.display = 'none';

        if (!name || !email || !password) {
            showError('Please fill in all fields.', errorContainer);
            return;
        }

        // Strict email validation
        if (!/^[^@]+@[^@]+\.[a-z]{2,}$/i.test(email)) {
            showError('Please enter a valid email (e.g., user@example.com)', errorContainer);
            return;
        }

        submitBtn.disabled = true;
        submitBtn.textContent = 'Registering...';

        try {
            const emailCheck = await fetch('check_email.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `email=${encodeURIComponent(email)}`
            });
            
            const emailData = await emailCheck.json();
            
            if (emailData.exists) {
                showError('Email already registered.', errorContainer);
                return;
            }

            const formData = new FormData();
            formData.append('name', name);
            formData.append('email', email);
            formData.append('password', password);

            const registerResponse = await fetch('insert.php', {
                method: 'POST',
                body: formData
            });

            const result = await registerResponse.json();

            if (result.success) {
                localStorage.setItem('userEmail', email);
                window.location.replace('index.html');
            } else {
                showError(result.message || 'Registration failed.', errorContainer);
            }
        } catch (error) {
            console.error('Error:', error);
            showError('Network error. Please try again.', errorContainer);
        } finally {
            submitBtn.disabled = false;
            submitBtn.textContent = 'Register';
        }
    });

    function showError(message, container) {
        container.style.display = 'block';
        const errorDiv = document.createElement('div');
        errorDiv.className = 'error-message';
        errorDiv.textContent = message;
        container.appendChild(errorDiv);
        container.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
});