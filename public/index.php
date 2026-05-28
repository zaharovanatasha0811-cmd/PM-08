<?php
// Включаем сессии для сохранения авторизации
session_start();

$host = '127.0.0.1';
$db   = 'test';
$user = 'root';
$pass = 'root';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host; dbname=$db; charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    echo json_encode(['success' => false, 'error' => 'Детали: ' . $e->getMessage()]);
    exit;
}

// ЕСЛИ ПРИШЕЛ POST-ЗАПРОС С ДАННЫМИ ФОРМЫ
$data = json_decode(file_get_contents('php://input'), true);
if ($data && isset($data['action'])) {
    header('Content-Type: application/json');
    $action = $data['action'];

    // 1. Логика регистрации
    if ($action === 'register') {
        $username = trim($data['username'] ?? '');
        $email = trim($data['email'] ?? '');
        $password = $data['password'] ?? '';

        if (empty($username) || empty($email) || empty($password)) {
            echo json_encode(['success' => false, 'error' => 'Заполните все поля']);
            exit;
        }

        // Проверяем дубликаты
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $email]);
        if ($stmt->fetch()) {
            echo json_encode(['success' => false, 'error' => 'Имя пользователя или Email заняты']);
            exit;
        }

        // Хэшируем пароль
        $password_hash = password_hash($password, PASSWORD_BCRYPT);

        $stmt = $pdo->prepare("INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?)");
        if ($stmt->execute([$username, $email, $password_hash])) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'error' => 'Ошибка записи в базу данных']);
        }
        exit;
    }

    // 2. Логика входа
    if ($action === 'login') {
        $username = trim($data['username'] ?? '');
        $password = $data['password'] ?? '';

        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'] ?? 'student';

            echo json_encode([
                'success' => true, 
                'username' => $user['username'],
                'role' => $_SESSION['role']
            ]);
        } else {
            echo json_encode(['success' => false, 'error' => 'Неверное имя или пароль']);
        }
        exit;
    }

    // 3. Логика выхода
    if ($action === 'logout') {
        session_destroy();
        echo json_encode(['success' => true]);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Автошкола</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-4">

  <div class="bg-white p-8 rounded-xl shadow-md w-full max-w-md">
    
    <!-- Страница регистрации -->
    <section id="page-register" class="space-y-4">
      <h2 class="text-2xl font-bold text-gray-800 text-center">Регистрация</h2>
      <input type="text" id="reg-name" placeholder="Имя пользователя" class="w-full p-2 border rounded-lg focus:outline-blue-500">
      <input type="email" id="email" placeholder="Почта" class="w-full p-2 border rounded-lg focus:outline-blue-500">
      <input type="password" id="reg-password" placeholder="Пароль" class="w-full p-2 border rounded-lg focus:outline-blue-500">
      <input type="password" id="reg-password2" placeholder="Повторите пароль" class="w-full p-2 border rounded-lg focus:outline-blue-500">
      <button id="btn-register" class="w-full bg-blue-600 hover:bg-blue-700 text-white p-2 rounded-lg font-semibold transition">Зарегистрироваться</button>
      <p class="text-center text-sm text-gray-600">Уже есть аккаунт? <a href="#" id="link-to-login" class="text-blue-600 hover:underline">Войти</a></p>
      <p id="reg-error" class="text-red-500 text-sm text-center hidden"></p>
    </section>

    <!-- Страница входа -->
    <section id="page-login" class="space-y-4 hidden">
      <h2 class="text-2xl font-bold text-gray-800 text-center">Вход</h2>
      <input type="text" id="login-name" placeholder="Имя пользователя" class="w-full p-2 border rounded-lg focus:outline-blue-500">
      <input type="password" id="login-password" placeholder="Пароль" class="w-full p-2 border rounded-lg focus:outline-blue-500">
      <button id="btn-login" class="w-full bg-blue-600 hover:bg-blue-700 text-white p-2 rounded-lg font-semibold transition">Войти</button>
      <p class="text-center text-sm text-gray-600">Нет аккаунта? <a href="#" id="link-to-register" class="text-blue-600 hover:underline">Регистрация</a></p>
      <p id="login-error" class="text-red-500 text-sm text-center hidden"></p>
    </section>

    <!-- Личный кабинет -->
    <section id="page-dashboard" class="space-y-4 hidden">
      <h2 class="text-2xl font-bold text-gray-800 text-center">Личный кабинет</h2>
      <div class="bg-blue-50 p-4 rounded-lg space-y-1">
        <p class="text-gray-700">Привет, <span id="current-user" class="font-bold text-blue-600"></span>!</p>
        <p class="text-sm text-gray-500">Сегодня <span id="data" class="font-medium"></span>!</p>
      </div>
      <button id="btn-curs" class="w-full bg-blue-600 hover:bg-blue-700 text-white p-2 rounded-lg font-semibold transition">Перейти к курсу</button>
      <button id="btn-logout" class="w-full bg-gray-500 hover:bg-gray-600 text-white p-2 rounded-lg font-semibold transition">Выйти</button>
    </section>

  </div>

  <!-- Передаем состояние сессии в JavaScript -->
  <script>
    const sessionUser = "<?= $_SESSION['username'] ?? '' ?>";
  </script>
  <script src="index.js"></script>    
</body>
</html>
