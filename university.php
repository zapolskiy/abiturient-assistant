<?php
require_once 'config.php';
requireAuth();

$uniId = (int)($_GET['id'] ?? 0);
// Здесь будет загрузка данных вуза из БД
$uni = [
    'id' => $uniId,
    'name' => 'Удмуртский государственный университет',
    'programs' => [
        ['name' => 'Прикладная информатика', 'passing' => 240, 'places' => 50],
        ['name' => 'Информационная безопасность', 'passing' => 255, 'places' => 30]
    ]
];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title><?= e($uni['name']) ?> — Информация</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; }
    body { background: #fff; color: #333; padding: 1.5rem; }
    .container { max-width: 800px; margin: 0 auto; }
    h1 { color: #0056b3; margin: 1rem 0; }
    .card { background: #f9f9f9; border-radius: 12px; padding: 1.5rem; margin-bottom: 1rem; }
    .program { padding: 1rem; border-bottom: 1px solid #eee; }
    .program:last-child { border-bottom: none; }
    .btn { display: inline-block; padding: 8px 16px; background: #0056b3; color: white; text-decoration: none; border-radius: 6px; margin-top: 1rem; }
    .btn:hover { background: #003d82; }
    .back { display: block; margin: 1.5rem 0; color: #0056b3; text-decoration: none; text-align: center; }
  </style>
</head>
<body>
  <div class="container">
    <h1><?= e($uni['name']) ?></h1>
    
    <div class="card">
      <h3>Направления подготовки</h3>
      <?php foreach ($uni['programs'] as $prog): ?>
        <div class="program">
          <strong><?= e($prog['name']) ?></strong><br>
          Проходной балл: <?= $prog['passing'] ?> | Мест: <?= $prog['places'] ?>
          <br>
          <a href="chances.php" class="btn">Оценить шансы</a>
        </div>
      <?php endforeach; ?>
    </div>
    
    <a href="search.php" class="back">← Вернуться к поиску</a>
  </div>
</body>
</html>