<?php
require_once 'config.php';
if (getCurrentUser()) {
    header('Location: dashboard.php');
    exit;
}

$error = $_SESSION['error'] ?? '';
unset($_SESSION['error']);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Ассистент для абитуриента — Вход</title>
  <style>
    /* ВАША СТИЛИЗАЦИЯ — без изменений */
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
    body { background: #ffffff; color: #333; display: flex; justify-content: center; align-items: center; min-height: 100vh; padding: 20px; }
    .auth-container { width: 100%; max-width: 420px; background: white; border-radius: 16px; box-shadow: 0 6px 24px rgba(0, 0, 0, 0.08); padding: 40px 30px; text-align: center; }
    .logo { font-size: 28px; font-weight: 700; color: #4361ee; margin-bottom: 32px; }
    .logo span { color: #333; }
    h2 { font-size: 24px; font-weight: 600; margin-bottom: 24px; color: #2b2d42; }
    .form-group { margin-bottom: 20px; text-align: left; }
    label { display: block; margin-bottom: 8px; font-weight: 500; color: #4a4a4a; font-size: 15px; }
    input { width: 100%; padding: 14px; border: 1px solid #ddd; border-radius: 10px; font-size: 16px; transition: border-color 0.2s; }
    input:focus { outline: none; border-color: #4361ee; }
    .btn { width: 100%; padding: 14px; background: #4361ee; color: white; border: none; border-radius: 10px; font-size: 17px; font-weight: 600; cursor: pointer; transition: background 0.2s; }
    .btn:hover { background: #3a56d4; }
    .link { display: block; margin-top: 16px; color: #4361ee; text-decoration: none; font-size: 15px; }
    .link:hover { text-decoration: underline; }
    .divider { margin: 24px 0; color: #aaa; font-size: 14px; }
    .back { margin-top: 24px; color: #666; font-size: 15px; cursor: pointer; }
    .back:hover { color: #4361ee; }
    .error { background: #fee; color: #c00; padding: 10px; border-radius: 8px; margin-bottom: 16px; font-size: 14px; }
  </style>
</head>
<body>
  <div class="auth-container" id="authScreen">
    <div class="logo">Ассистент<span> для абитуриента</span></div>

    <?php if ($error): ?>
      <div class="error"><?= e($error) ?></div>
    <?php endif; ?>

    <!-- Экран входа -->
    <div id="loginForm">
      <h2>Войти в аккаунт</h2>
      <form method="POST" action="auth.php">
        <input type="hidden" name="action" value="login">
        <div class="form-group">
          <label for="loginEmail">Email</label>
          <input type="email" id="loginEmail" name="email" placeholder="example@school.ru" required />
        </div>
        <div class="form-group">
          <label for="loginPassword">Пароль</label>
          <input type="password" id="loginPassword" name="password" placeholder="••••••••" required />
        </div>
        <button class="btn" type="submit">Войти</button>
      </form>
      <a href="#" class="link" onclick="showScreen('forgotPassword'); return false;">Забыли пароль?</a>
      <div class="divider">или</div>
      <a href="#" class="link" onclick="showScreen('register'); return false;">Создать аккаунт</a>
    </div>

    <!-- Экран регистрации -->
    <div id="registerForm" style="display: none;">
      <h2>Создать аккаунт</h2>
      <form method="POST" action="auth.php">
        <input type="hidden" name="action" value="register">
        <div class="form-group">
          <label for="regEmail">Email</label>
          <input type="email" id="regEmail" name="email" placeholder="example@school.ru" required />
        </div>
        <div class="form-group">
          <label for="regPassword">Пароль</label>
          <input type="password" id="regPassword" name="password" placeholder="Минимум 6 символов" required />
        </div>
        <button class="btn" type="submit">Зарегистрироваться</button>
      </form>
      <div class="back" onclick="showScreen('login')">← Назад ко входу</div>
    </div>

    <!-- Экран восстановления пароля (заглушка) -->
    <div id="forgotPassword" style="display: none;">
      <h2>Восстановить пароль</h2>
      <p style="margin-bottom: 20px; color: #555;">Функция восстановления будет добавлена позже.</p>
      <div class="back" onclick="showScreen('login')">← Назад ко входу</div>
    </div>
  </div>

  <script>
    function showScreen(screenId) {
      document.getElementById('loginForm').style.display = 'none';
      document.getElementById('registerForm').style.display = 'none';
      document.getElementById('forgotPassword').style.display = 'none';
      document.getElementById(screenId).style.display = 'block';
    }
    document.addEventListener('DOMContentLoaded', () => {
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('tab') === 'register') {
    showScreen('registerForm');
  }
});
</script>
</body>
</html>