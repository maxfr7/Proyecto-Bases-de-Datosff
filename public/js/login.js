
const toggle = document.querySelector('.password-toggle');
const password = document.querySelector('#password');

if (toggle && password) {
    toggle.addEventListener('click', () => {
        const isVisible = password.type === 'text';
        password.type = isVisible ? 'password' : 'text';
        toggle.textContent = isVisible ? 'Mostrar' : 'Ocultar';
        toggle.setAttribute('aria-pressed', String(!isVisible));
        password.focus();
    });

}
