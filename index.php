<?php
require_once 'config.php';
$user = getCurrentUser();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Подбери вуз по баллам ЕГЭ</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; }
    body { background-color: #ffffff; color: #333; line-height: 1.6; }
    header { padding: 2rem 1rem; text-align: center; max-width: 800px; margin: 0 auto; }
    h1 { font-size: 2.5rem; margin-bottom: 1rem; color: #0056b3; }
    p.description { font-size: 1.2rem; margin-bottom: 2rem; color: #555; }
    .cta-button { display: inline-block; padding: 12px 32px; background-color: #0056b3; color: white; text-decoration: none; font-size: 1.1rem; font-weight: bold; border-radius: 8px; transition: background-color 0.3s; }
    .cta-button:hover { background-color: #003d82; }
    .section { padding: 3rem 1rem; max-width: 900px; margin: 0 auto; }
    .section-title { text-align: center; margin-bottom: 2rem; font-size: 1.8rem; color: #0056b3; }
    .cards { display: flex; flex-wrap: wrap; gap: 2rem; justify-content: center; }
    .card { background: #f9f9f9; border: 1px solid #e0e0e0; border-radius: 10px; padding: 1.5rem; width: 250px; text-align: center; box-shadow: 0 2px 6px rgba(0,0,0,0.05); }
    .card h3 { margin-bottom: 0.75rem; color: #0056b3; }
    .stats { text-align: center; font-size: 1.3rem; font-weight: bold; color: #0056b3; margin-top: 1rem; }
    .auth-links { text-align: center; margin-top: 1rem; }
    .auth-links a { margin: 0 10px; color: #0056b3; text-decoration: none; }
    .auth-links a:hover { text-decoration: underline; }
    @media (max-width: 600px) { h1 { font-size: 2rem; } .card { width: 100%; } }
  </style>
</head>
<body>

  <header>
    <h1>Подбери вуз по баллам ЕГЭ за 5 минут</h1>
    <p class="description">Введи свои баллы — мы покажем, куда ты можешь поступить и насколько шансы высоки</p>
    
    <?php if ($user): ?>
      <a href="dashboard.php" class="cta-button">Перейти в кабинет</a>
      <div class="auth-links">
        <span>Вы вошли как <?= e($user['email']) ?></span> | 
        <a href="logout.php">Выйти</a>
      </div>
    <?php else: ?>
      <a href="login.php" class="cta-button">Начать подбор</a>
      <div class="auth-links">
        <a href="login.php">Войти</a> | 
        <a href="login.php?tab=register">Регистрация</a>
      </div>
    <?php endif; ?>
  </header>

  <section class="section">
    <h2 class="section-title">Как это работает?</h2>
    <div class="cards">
      <div class="card">
        <h3>1. Введи баллы</h3>
        <p>Укажи свои результаты ЕГЭ — быстро и без регистрации</p>
      </div>
      <div class="card">
        <h3>2. Получи список</h3>
        <p>Мы подберём подходящие вузы с учётом проходных баллов</p>
      </div>
      <div class="card">
        <h3>3. Оцени шансы</h3>
        <p>Увидь вероятность поступления в каждый вуз</p>
      </div>
    </div>
  </section>

  <section class="section" style="background-color: #f5f9ff; text-align: center;">
    <div class="stats">Более 10 000 абитуриентов нашли свой вуз</div>
  </section>

  <div id="start" style="padding: 3rem 1rem; text-align: center;">
    <p>Форма ввода баллов будет здесь (после авторизации)</p>
  </div>

</body>
</html>