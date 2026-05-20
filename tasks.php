<?php
require_once 'config.php';
requireAuth();

$user = getCurrentUser();
$scores = getUserScores($user['id']);
$subjects = [
    'Математика (профиль)' => [
        'topics' => [
            'Тригонометрические уравнения' => [
                ['title' => 'Задание №12 — Тригонометрические уравнения', 'url' => 'https://math-ege.sdamgia.ru/problem?id=505427', 'type' => 'task'],
                ['title' => 'Тренировочный вариант по теме', 'url' => 'https://math-ege.sdamgia.ru/test?theme=129', 'type' => 'test'],
                ['title' => 'Теория + разбор типовых задач', 'url' => 'https://math-ege.sdamgia.ru/theory?theme=129', 'type' => 'theory']
            ],
            'Производная и её применение' => [
                ['title' => 'Задание №11 — Производная', 'url' => 'https://math-ege.sdamgia.ru/problem?id=26815', 'type' => 'task'],
                ['title' => 'Видео-разбор сложных задач', 'url' => '#', 'type' => 'video']
            ]
        ]
    ],
    'Русский язык' => [
        'topics' => [
            'Орфография и пунктуация' => [
                ['title' => 'Задание №15 — Знаки препинания', 'url' => 'https://rus-ege.sdamgia.ru/problem?id=12345', 'type' => 'task'],
                ['title' => 'Правила с примерами', 'url' => 'https://rus-ege.sdamgia.ru/theory?theme=15', 'type' => 'theory']
            ]
        ]
    ],
    'Информатика' => [
        'topics' => [
            'Алгоритмы и программирование' => [
                ['title' => 'Задание №24 — Программирование', 'url' => 'https://inf-ege.sdamgia.ru/problem?id=31234', 'type' => 'task'],
                ['title' => 'Интерактивный тренажёр', 'url' => '#', 'type' => 'interactive']
            ]
        ]
    ]
];

$progress = [
    'Математика (профиль)' => ['completed' => 3, 'total' => 8],
    'Русский язык' => ['completed' => 5, 'total' => 6],
    'Информатика' => ['completed' => 1, 'total' => 5]
];

$currentSubject = $_GET['subject'] ?? 'Математика (профиль)';
$currentTopics = $subjects[$currentSubject]['topics'] ?? [];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Панель заданий — Подготовка к ЕГЭ</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
    body { background-color: #ffffff; color: #000000; line-height: 1.6; padding: 20px; max-width: 900px; margin: 0 auto; }
    header { text-align: center; margin-bottom: 32px; padding-top: 20px; }
    h1 { font-size: 28px; font-weight: 700; color: #0056b3; margin-bottom: 12px; }
    .subtitle { font-size: 18px; color: #333; max-width: 600px; margin: 0 auto; }
    .card { background: #ffffff; border: 1px solid #e0e0e0; border-radius: 12px; padding: 24px; margin-bottom: 32px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); }
    .subject-select { margin-bottom: 20px; }
    .subject-select label { font-weight: bold; color: #0056b3; display: block; margin-bottom: 8px; }
    .subject-select select { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px; font-size: 1rem; }
    .subject { font-size: 20px; font-weight: 600; color: #0056b3; margin-bottom: 8px; }
    .topic { font-size: 18px; font-weight: 600; color: #000; margin: 20px 0 12px; padding-bottom: 8px; border-bottom: 1px solid #eee; }
    .tasks h3 { font-size: 18px; margin-bottom: 16px; color: #0056b3; }
    .task-list { list-style: none; }
    .task-list li { margin-bottom: 12px; }
    .task-list a { color: #0056b3; text-decoration: none; font-weight: 500; display: flex; align-items: center; gap: 8px; }
    .task-list a:hover { text-decoration: underline; }
    .task-type { font-size: 0.8rem; padding: 2px 8px; border-radius: 4px; background: #eef4ff; color: #0056b3; }
    .extra { display: flex; flex-wrap: wrap; gap: 24px; margin-top: 24px; }
    .tip, .progress-box { flex: 1; min-width: 250px; background: #f8f9fa; padding: 16px; border-radius: 10px; border-left: 4px solid #0056b3; }
    .tip h4, .progress-box h4 { font-size: 16px; margin-bottom: 8px; color: #0056b3; }
    .tip p, .progress-box p { font-size: 15px; color: #333; }
    .progress-bar { height: 8px; background: #e0e0e0; border-radius: 4px; margin-top: 8px; overflow: hidden; }
    .progress-fill { height: 100%; background: #0056b3; border-radius: 4px; transition: width 0.3s; }
    .back-link { display: block; text-align: center; margin: 1.5rem 0; color: #0056b3; text-decoration: none; }
    .back-link:hover { text-decoration: underline; }
    .score-badge { display: inline-block; background: #eef7ff; color: #0056b3; padding: 4px 12px; border-radius: 20px; font-size: 0.9rem; margin-left: 10px; }
    @media (max-width: 600px) { .extra { flex-direction: column; } h1 { font-size: 24px; } .subtitle { font-size: 16px; } }
  </style>
</head>
<body>

  <header>
    <h1>Готовься к ЕГЭ по темам — без воды и лишнего</h1>
    <p class="subtitle">Выбери предмет и тему — мы подберём актуальные задания с «Решу ЕГЭ», чтобы ты закрыл пробелы и набрал максимум баллов</p>
    <?php if (!empty($scores)): ?>
      <p style="margin-top: 10px;">
        Ваши баллы: 
        <?php foreach ($scores as $s): ?>
          <span class="score-badge"><?= e($s['subject']) ?>: <?= (int)$s['score'] ?></span>
        <?php endforeach; ?>
      </p>
    <?php endif; ?>
  </header>

  <main>
    <div class="card">
      <!-- Выбор предмета -->
      <div class="subject-select">
        <label for="subject">Выберите предмет:</label>
        <select id="subject" onchange="window.location.href='tasks.php?subject='+this.value">
          <?php foreach ($subjects as $subjName => $subjData): ?>
            <option value="<?= e($subjName) ?>" <?= $subjName === $currentSubject ? 'selected' : '' ?>>
              <?= e($subjName) ?>
              <?php if (isset($progress[$subjName])): ?>
                (<?= $progress[$subjName]['completed'] ?>/<?= $progress[$subjName]['total'] ?>)
              <?php endif; ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="subject">Предмет: <?= e($currentSubject) ?></div>

      <?php if (empty($currentTopics)): ?>
        <p style="color: #666; text-align: center; padding: 20px;">Темы для этого предмета будут добавлены скоро</p>
      <?php else: ?>
        <?php foreach ($currentTopics as $topicName => $tasks): ?>
          <div class="topic"><?= e($topicName) ?></div>
          <div class="tasks">
            <ul class="task-list">
              <?php foreach ($tasks as $task): ?>
                <li>
                  <a href="<?= e($task['url']) ?>" target="_blank" rel="noopener">
                    <?php
                    $icons = ['task' => '📝', 'test' => '🧪', 'theory' => '📖', 'video' => '🎬', 'interactive' => '🎮'];
                    $icon = $icons[$task['type']] ?? '🔗';
                    ?>
                    <?= $icon ?> <?= e($task['title']) ?>
                    <span class="task-type"><?= e($task['type']) ?></span>
                  </a>
                </li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>

      <div class="extra">
        <div class="tip">
          <h4>💡 Совет дня</h4>
          <p>Реши 5 заданий сегодня — завтра будет легче! Регулярность важнее длительности.</p>
        </div>
        <div class="progress-box">
          <h4>📊 Твой прогресс</h4>
          <?php if (isset($progress[$currentSubject])): ?>
            <p>Выполнено: <strong><?= $progress[$currentSubject]['completed'] ?> из <?= $progress[$currentSubject]['total'] ?></strong> тем</p>
            <div class="progress-bar">
              <div class="progress-fill" style="width: <?= ($progress[$currentSubject]['completed'] / $progress[$currentSubject]['total']) * 100 ?>%"></div>
            </div>
          <?php else: ?>
            <p>Начни с первой темы, чтобы отслеживать прогресс!</p>
          <?php endif; ?>
        </div>
      </div>
    </div>
    
    <a href="dashboard.php" class="back-link">← Вернуться в личный кабинет</a>
  </main>

</body>
</html>