<?php
require_once 'config.php';
requireAuth();

$user = getCurrentUser();
$scores = getUserScores($user['id']);
$userTotalScore = array_sum(array_column($scores, 'score'));

$selectedUniversity = [
    'id' => 1,
    'name' => 'Удмуртский государственный университет',
    'program' => 'Прикладная информатика',
    'passingScore' => 240,
    'city' => 'Ижевск',
    'type' => 'budget'
];

$diff = $userTotalScore - $selectedUniversity['passingScore'];

if ($diff >= 0) {
    $chance = 'Высокие';
    $chanceClass = 'chance-high';
    $recommendation = 'Поздравляем! Ваши баллы выше проходного — вы в числе лидеров конкурса. Рекомендуем подать документы в приоритетном порядке.';
} elseif ($diff >= -19) {
    $chance = 'Средние';
    $chanceClass = 'chance-medium';
    $need = abs($diff) + 1;
    $recommendation = "У вас есть шанс поступить! Подтяните результат хотя бы на {$need} балл(ов) — например, решите больше задач по профильной математике или информатике.";
} else {
    $chance = 'Низкие';
    $chanceClass = 'chance-low';
    $need = abs($diff);
    $recommendation = "Сейчас шансы невысоки. Но всё возможно! Улучшите баллы на {$need} — пройдите бесплатные курсы по слабым предметам или подайте документы на менее конкурентные направления.";
}


$minScore = 180;
$maxScore = 280;
$range = $maxScore - $minScore;
function getPosition($score, $min, $range) {
    return (($score - $min) / $range) * 100;
}
$userPos = getPosition($userTotalScore, $minScore, $range);
$passingPos = getPosition($selectedUniversity['passingScore'], $minScore, $range);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Ваши шансы поступить</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; }
    body { background-color: #ffffff; color: #333; padding: 1.5rem; }
    .container { max-width: 800px; margin: 0 auto; }
    h1 { font-size: 1.6rem; margin: 1.5rem 0; color: #0056b3; text-align: center; }
    .chance-visualizer { background: #f9f9f9; border-radius: 12px; padding: 1.5rem; margin: 1.5rem 0; text-align: center; }
    .scale-container { position: relative; height: 60px; margin: 1.5rem 0; background: #e0e0e0; border-radius: 30px; overflow: hidden; }
    .passing-mark { position: absolute; top: 0; bottom: 0; width: 2px; background: #000; z-index: 2; }
    .passing-label { position: absolute; top: -28px; left: -30px; width: 60px; font-size: 0.85rem; text-align: center; font-weight: bold; }
    .user-marker { position: absolute; top: -10px; width: 24px; height: 24px; background: #0056b3; border: 3px solid white; border-radius: 50%; z-index: 3; box-shadow: 0 2px 6px rgba(0,0,0,0.2); transition: left 0.5s ease; }
    .user-label { position: absolute; top: 30px; left: -30px; width: 60px; font-size: 0.85rem; font-weight: bold; color: #0056b3; text-align: center; }
    .chance-badge { display: inline-block; padding: 6px 14px; border-radius: 20px; font-weight: bold; margin-top: 1rem; }
    .chance-high { background-color: #d4edda; color: #155724; }
    .chance-medium { background-color: #fff3cd; color: #856404; }
    .chance-low { background-color: #f8d7da; color: #721c24; }
    .recommendation { margin-top: 1.5rem; padding: 1rem; background: #eef7ff; border-left: 4px solid #0056b3; border-radius: 0 8px 8px 0; text-align: left; }
    .recommendation h3 { color: #0056b3; margin-bottom: 0.5rem; }
    .demo-controls { margin-top: 2rem; padding: 1rem; background: #f0f8ff; border-radius: 10px; }
    .demo-controls label { display: block; margin-bottom: 0.5rem; font-weight: bold; color: #0056b3; }
    .demo-controls input { width: 100%; max-width: 300px; }
    .uni-info { background: #f9f9f9; padding: 1rem; border-radius: 8px; margin-bottom: 1rem; text-align: left; }
    .uni-info p { margin: 0.3rem 0; }
    .back-link { display: block; text-align: center; margin: 1.5rem 0; color: #0056b3; text-decoration: none; }
    .back-link:hover { text-decoration: underline; }
    .score-summary { text-align: center; margin: 1rem 0; font-size: 1.1rem; }
    .score-summary strong { color: #0056b3; }
  </style>
</head>
<body>
  <div class="container">
    <h1>Ваши шансы поступить</h1>
    
    <div class="uni-info">
      <p><strong>Вуз:</strong> <?= e($selectedUniversity['name']) ?></p>
      <p><strong>Направление:</strong> <?= e($selectedUniversity['program']) ?></p>
      <p><strong>Город:</strong> <?= e($selectedUniversity['city']) ?> | <strong>Тип:</strong> <?= $selectedUniversity['type'] === 'budget' ? 'Бюджет' : 'Платное' ?></p>
      <p><strong>Проходной балл:</strong> <?= $selectedUniversity['passingScore'] ?></p>
    </div>

    <div class="score-summary">
      Ваши баллы: <strong><?= $userTotalScore ?></strong> из <?= $selectedUniversity['passingScore'] ?> проходных
    </div>

    <div class="chance-visualizer">
      <div class="scale-container" id="scale">
        <div class="passing-mark" id="passing-mark" style="left: <?= $passingPos ?>%">
          <div class="passing-label"><?= $selectedUniversity['passingScore'] ?></div>
        </div>
        <div class="user-marker" id="user-marker" style="left: <?= $userPos ?>%">
          <div class="user-label" id="user-label"><?= $userTotalScore ?></div>
        </div>
      </div>

      <div class="chance-badge <?= $chanceClass ?>" id="chance-badge"><?= $chance ?> шансы</div>

      <div class="recommendation" id="recommendation">
        <h3>Что можно сделать?</h3>
        <p><?= $recommendation ?></p>
      </div>
    </div>

    <!-- Демо-слайдер для изменения баллов (можно убрать в продакшене) -->
    <div class="demo-controls">
      <label for="score-slider">Измените свои баллы (для демонстрации):</label>
      <input type="range" id="score-slider" min="180" max="280" value="<?= $userTotalScore ?>" step="1" />
      <p>Ваши баллы: <strong id="slider-value"><?= $userTotalScore ?></strong></p>
    </div>
    
    <a href="search.php" class="back-link">← Вернуться к подбору вузов</a>
  </div>

  <script>
    const passingScore = <?= $selectedUniversity['passingScore'] ?>;
    const minScore = 180;
    const maxScore = 280;
    const range = maxScore - minScore;

    function getPosition(score) {
      return ((score - minScore) / range) * 100;
    }

    function updateVisualizer(score) {
      document.getElementById('slider-value').textContent = score;
      document.getElementById('user-label').textContent = score;
      
      const userPos = getPosition(score);
      document.getElementById('user-marker').style.left = userPos + '%';
      
      const diff = score - passingScore;
      let chance, badgeClass, recText, badgeText;

      if (diff >= 0) {
        chance = 'Высокие шансы';
        badgeClass = 'chance-high';
        badgeText = 'Высокие';
        recText = 'Поздравляем! Ваши баллы выше проходного — вы в числе лидеров конкурса. Рекомендуем подать документы в приоритетном порядке.';
      } else if (diff >= -19) {
        chance = 'Средние шансы';
        badgeClass = 'chance-medium';
        badgeText = 'Средние';
        const need = Math.abs(diff) + 1;
        recText = `У вас есть шанс поступить! Подтяните результат хотя бы на ${need} балл(ов) — например, решите больше задач по профильной математике или информатике.`;
      } else {
        chance = 'Низкие шансы';
        badgeClass = 'chance-low';
        badgeText = 'Низкие';
        const need = Math.abs(diff);
        recText = `Сейчас шансы невысоки. Но всё возможно! Улучшите баллы на ${need} — пройдите бесплатные курсы по слабым предметам или подайте документы на менее конкурентные направления.`;
      }

      const badge = document.getElementById('chance-badge');
      badge.className = 'chance-badge ' + badgeClass;
      badge.textContent = badgeText + ' шансы';
      
      document.getElementById('recommendation').innerHTML = `<h3>Что можно сделать?</h3><p>${recText}</p>`;
    }

    document.getElementById('score-slider').addEventListener('input', (e) => {
      updateVisualizer(parseInt(e.target.value, 10));
    });
  </script>
</body>
</html>