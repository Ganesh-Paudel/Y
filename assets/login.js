const toggle = document.querySelector('#toggle');
const password = document.querySelector('#password');
toggle.hidden = false;
toggle.onclick = () => {
    const show = password.type === 'password';
    password.type = show ? 'text' : 'password';
    toggle.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
};
const dialog = document.querySelector('dialog');
document.querySelectorAll('[data-info]').forEach(button => {
    button.onclick = () => {
        dialog.querySelector('p').textContent = button.dataset.info;
        dialog.showModal();
    };
});
const username = document.querySelector('#username');
const remember = document.querySelector('#remember');
try {
    const saved = localStorage.getItem('y.username');
    remember.checked = !!saved;
    if (!username.value && saved) username.value = saved;
    remember.onchange = () => {
        if (!remember.checked) localStorage.removeItem('y.username');
    };
    username.form.addEventListener('submit', () => {
        if (remember.checked) localStorage.setItem('y.username', username.value.trim());
    });
} catch {
    remember.disabled = true;
}
