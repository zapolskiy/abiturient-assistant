<?php
require_once 'config.php';
requireAuth();

$user = getCurrentUser();
$scores = getUserScores($user['id']);
$totalScore = array_sum(array_column($scores, 'score'));
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Личный кабинет</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; }
    body { background-color: #ffffff; color: #333; line-height: 1.6; padding: 1.5rem; }
    .container { max-width: 900px; margin: 0 auto; }
    h1 { font-size: 1.8rem; margin: 1.5rem 0; color: #0056b3; text-align: center; }
    .section { background: #f9f9f9; border-radius: 12px; padding: 1.5rem; margin-bottom: 1.5rem; box-shadow: 0 2px 6px rgba(0,0,0,0.03); }
    .section h2 { font-size: 1.3rem; margin-bottom: 1rem; color: #0056b3; }
    .btn { display: inline-block; padding: 8px 16px; background-color: #0056b3; color: white; text-decoration: none; border-radius: 6px; font-size: 0.95rem; font-weight: bold; cursor: pointer; border: none; }
    .btn:hover { background-color: #003d82; }
    .btn-sm { font-size: 0.9rem; padding: 6px 12px; }
    .scores-list { list-style: none; }
    .scores-list li { display: flex; justify-content: space-between; padding: 0.5rem 0; border-bottom: 1px solid #eee; }
    .scores-list li:last-child { border-bottom: none; }
    .stats { display: flex; gap: 1rem; flex-wrap: wrap; margin-top: 1rem; }
    .stat-card { background: white; border: 1px solid #e0e0e0; border-radius: 8px; padding: 1rem; flex: 1; min-width: 180px; text-align: center; }
    .stat-card strong { display: block; font-size: 1.4rem; color: #0056b3; margin-bottom: 0.25rem; }
    .settings-list { list-style: none; }
    .settings-list li { padding: 0.75rem 0; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #eee; }
    .settings-list li:last-child { border-bottom: none; }
    .link { color: #0056b3; text-decoration: none; font-weight: bold; }
    .link:hover { text-decoration: underline; }
    .user-info { text-align: center; margin-bottom: 1rem; color: #666; }
    @media (max-width: 600px) { .stats { flex-direction: column; } .section { padding: 1rem; } }
  </style>
</head>
<body>
  <div class="container">
    <h1>Личный кабинет</h1>
    
    <div class="user-info">
      <strong><?= e($user['email']) ?></strong> | 
      <a href="logout.php" class="link">Выйти</a>
    </div>

    <!-- Мои баллы -->
    <div class="section">
      <h2>Мои баллы ЕГЭ</h2>
      <?php if (empty($scores)): ?>
        <p>Баллы ещё не добавлены</p>
      <?php else: ?>
        <ul class="scores-list">
          <?php foreach ($scores as $item): ?>
            <li><strong><?= e($item['subject']) ?>:</strong> <?= (int)$item['score'] ?> баллов</li>
          <?php endforeach; ?>
        </ul>
        <p><strong>Сумма:</strong> <?= $totalScore ?> баллов</p>
      <?php endif; ?>
      <a href="enter-scores.php" class="btn btn-sm" style="margin-top: 1rem;">Изменить баллы</a>
    </div>

    <!-- Статистика (заглушка) -->
    <div class="section">
      <h2>Ваша статистика</h2>
      <div class="stats">
        <div class="stat-card">
          <strong>3</strong>
          Вузов просмотрено
        </div>
        <div class="stat-card">
          <strong>2</strong>
          Направления с высокими шансами
        </div>
      </div>
    </div>

    <!-- Избранные вузы (заглушка) -->
    <div class="section">
      <h2>Избранные вузы</h2>
      <p>Вы ещё не добавили вузы в избранное</p>
    </div>

    <!-- Навигация -->
    <div class="section">
      <h2>Быстрый доступ</h2>
      <div style="display: flex; gap: 10px; flex-wrap: wrap;">
        <a href="enter-scores.php" class="btn">📝 Ввести баллы</a>
        <a href="search.php" class="btn">🔍 Подобрать вуз</a>
        <a href="tasks.php" class="btn">📚 Подготовка</a>
      </div>
    </div>
  </div>
</body>
</html>