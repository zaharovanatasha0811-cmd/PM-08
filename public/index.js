// Элементы страниц
const pageRegister = document.getElementById('page-register');
const pageLogin = document.getElementById('page-login');
const pageDashboard = document.getElementById('page-dashboard');

// Переключатели страниц
document.getElementById('link-to-login').onclick = (e) => { e.preventDefault(); switchPage('login'); };
document.getElementById('link-to-register').onclick = (e) => { e.preventDefault(); switchPage('register'); };

function switchPage(page) {
    pageRegister.classList.add('hidden');
    pageLogin.classList.add('hidden');
    pageDashboard.classList.add('hidden');
    
    if (page === 'register') pageRegister.classList.remove('hidden');
    if (page === 'login') pageLogin.classList.remove('hidden');
    if (page === 'dashboard') pageDashboard.classList.remove('hidden');
}

document.getElementById('data').innerText = new Date().toLocaleDateString('ru-RU');

// Функция для отправки данных на сервер
async function sendRequest(data) {
    const response = await fetch(window.location.href, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(data)
    });
    return await response.json();
}

// Зарегистрироваться
document.getElementById('btn-register').onclick = async () => {
    const username = document.getElementById('reg-name').value;
    const email = document.getElementById('email').value;
    const password = document.getElementById('reg-password').value;
    const password8 = document.getElementById('reg-password2').value;
    const errBlock = document.getElementById('reg-error');

    errBlock.classList.add('hidden');

    if (password !== password8) {
        errBlock.innerText = "Пароли не совпадают!";
        errBlock.classList.remove('hidden');
        return;
    }

    const res = await sendRequest({ action: 'register', username, email, password });
    if (res.success) {
        alert('Регистрация успешна! Теперь вы можете войти.');
        switchPage('login');
    } else {
        errBlock.innerText = res.error;
        errBlock.classList.remove('hidden');
    }
};

// Войти
document.getElementById('btn-login').onclick = async () => {
    const username = document.getElementById('login-name').value;
    const password = document.getElementById('login-password').value;
    const errBlock = document.getElementById('login-error');

    errBlock.classList.add('hidden');

    const res = await sendRequest({ action: 'login', username, password });
    if (res.success) {
        enterDashboard(res.username);
    } else {
        errBlock.innerText = res.error;
        errBlock.classList.remove('hidden');
    }
};

function enterDashboard(username) {
    document.getElementById('current-user').innerText = username;
    switchPage('dashboard');
}

// Выйти
document.getElementById('btn-logout').onclick = async () => {
    const res = await sendRequest({ action: 'logout' });
    if (res.success) {
        switchPage('login');
    }
};

// Если пользователь уже авторизован (проверка сессии из PHP)
if (sessionUser) {
    enterDashboard(sessionUser);
}
