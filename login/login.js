document.addEventListener('DOMContentLoaded', () => {
    const registerContainer = document.getElementById('register-container');
    const loginContainer = document.getElementById('login-container');
    const showLogin = document.getElementById('show-login');
    const showRegister = document.getElementById('show-register');

    showLogin.addEventListener('click', () => {
        loginContainer.classList.add('active');
        registerContainer.classList.remove('active');
    });

    showRegister.addEventListener('click', () => {
        registerContainer.classList.add('active');
        loginContainer.classList.remove('active');
    });

    loginContainer.classList.add('active');
});