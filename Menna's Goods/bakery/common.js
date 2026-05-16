// common.js - Final Version
document.addEventListener('DOMContentLoaded', function() {
    initializeNavigation();
    setupLogoutHandler();
});

async function initializeNavigation() {
    try {
        // Check server-side login status first
        const response = await fetch('check_login_status.php', {
            credentials: 'include'
        });
        const data = await response.json();

        // Update local storage with server status
        if (data.logged_in) {
            localStorage.setItem('isLoggedIn', 'true');
            if (data.user_name) {
                localStorage.setItem('userName', data.user_name);
            }
        } else {
            localStorage.setItem('isLoggedIn', 'false');
        }

        updateNavigationUI(data.logged_in || localStorage.getItem('isLoggedIn') === 'true');
    } catch (error) {
        console.error('Navigation initialization error:', error);
        updateNavigationUI(localStorage.getItem('isLoggedIn') === 'true');
    }
}

function updateNavigationUI(isLoggedIn) {
    const userName = localStorage.getItem('userName');
    const userEmail = localStorage.getItem('userEmail');

    const elements = {
        login: document.getElementById('nav-login'),
        register: document.getElementById('nav-register'),
        logout: document.getElementById('nav-logout'),
        orderHistory: document.getElementById('nav-order-history'),
        userInfo: document.getElementById('user-info')
    };

    if (isLoggedIn) {
        // Hide login/register, show logout/order history
        if (elements.login) elements.login.style.display = 'none';
        if (elements.register) elements.register.style.display = 'none';
        if (elements.logout) elements.logout.style.display = 'block';
        if (elements.orderHistory) elements.orderHistory.style.display = 'block';
        if (elements.userInfo) {
            elements.userInfo.textContent = `Welcome, ${userName || userEmail || 'User'}`;
            elements.userInfo.style.display = 'block';
        }
    } else {
        // Show login/register, hide logout/order history
        if (elements.login) elements.login.style.display = 'block';
        if (elements.register) elements.register.style.display = 'block';
        if (elements.logout) elements.logout.style.display = 'none';
        if (elements.orderHistory) elements.orderHistory.style.display = 'none';
        if (elements.userInfo) elements.userInfo.style.display = 'none';
    }
}

function setupLogoutHandler() {
    const logoutLink = document.getElementById('logout-link');
    if (logoutLink) {
        logoutLink.addEventListener('click', function(e) {
            e.preventDefault();
            logout();
        });
    }
}

async function logout() {
    try {
        await fetch('logout.php', {
            method: 'GET',
            credentials: 'include'
        });
        
        // Clear client-side state
        localStorage.clear();
        
        // Force full page reload to ensure clean state
        window.location.href = 'index.html';
    } catch (error) {
        console.error('Logout error:', error);
        localStorage.clear();
        window.location.href = 'index.html';
    }
}

// Make this function available globally for other scripts
window.updateNavigation = updateNavigationUI;