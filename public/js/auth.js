// public/js/auth.js
document.addEventListener('DOMContentLoaded', () => {
    const registerForm = document.getElementById('registerForm');
    const loginForm = document.getElementById('loginForm');
    const errorDiv = document.getElementById('error');

    if (registerForm) {
        registerForm.addEventListener('submit', (e) => {
            const companyName = document.getElementById('company_name').value.trim();
            const firstName = document.getElementById('first_name').value.trim();
            const lastName = document.getElementById('last_name').value.trim();
            const email = document.getElementById('email').value.trim();
            const password = document.getElementById('password').value.trim();
            const confirmPassword = document.getElementById('confirm_password').value.trim();
            const categoryName = document.getElementById('category_name').value.trim();
            const categoryDescription = document.getElementById('category_description').value.trim();

            let errors = [];
            if (!companyName) errors.push('Company name is required.');
            if (!firstName) errors.push('First name is required.');
            if (!lastName) errors.push('Last name is required.');
            if (!email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) errors.push('Valid email is required.');
            if (!password || password.length < 6) errors.push('Password must be at least 6 characters.');
            if (password !== confirmPassword) errors.push('Passwords do not match.');
            if (!categoryName) errors.push('Category name is required.');
            if (!categoryDescription) errors.push('Category description is required.');

            if (errors.length > 0) {
                e.preventDefault();
                if (errorDiv) {
                    errorDiv.innerHTML = errors.map(error => `<p class="text-danger">${error}</p>`).join('');
                } else {
                    const alertHtml = `<div id="error" class="alert alert-danger">${errors.map(error => `<p>${error}</p>`).join('')}</div>`;
                    registerForm.insertAdjacentHTML('beforebegin', alertHtml);
                }
            }
        });
    }

    if (loginForm) {
        loginForm.addEventListener('submit', (e) => {
            const email = document.getElementById('email').value.trim();
            const password = document.getElementById('password').value.trim();

            let errors = [];
            if (!email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) errors.push('Valid email is required.');
            if (!password) errors.push('Password is required.');

            if (errors.length > 0) {
                e.preventDefault();
                if (errorDiv) {
                    errorDiv.innerHTML = errors.map(error => `<p class="text-danger">${error}</p>`).join('');
                } else {
                    const alertHtml = `<div id="error" class="alert alert-danger">${errors.map(error => `<p>${error}</p>`).join('')}</div>`;
                    loginForm.insertAdjacentHTML('beforebegin', alertHtml);
                }
            }
        });
    }
});