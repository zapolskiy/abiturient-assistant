<?php
require_once 'config.php';
requireAuth();

$user = getCurrentUser();
$scores = getUserScores($user['id']);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_scores'])) {
    $newScores = [];
    
    if (isset($_POST['subject']) && is_array($_POST['subject'])) {
        foreach ($_POST['subject'] as $i => $subj) {
            $score = (int)($_POST['score'][$i] ?? 0);
            if ($subj && $score >= 0 && $score <= 100) {
                $newScores[] = ['subject' => $subj, 'score' => $score];
            }
        }
    }
    
    saveUserScores($user['id'], $newScores);
    header('Location: dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Введи баллы ЕГЭ</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; }
    body { background-color: #ffffff; color: #333; line-height: 1.6; padding: 2rem 1rem; }
    .container { max-width: 600px; margin: 0 auto; }
    h1 { font-size: 1.8rem; margin-bottom: 1.5rem; color: #0056b3; text-align: center; }
    .hint { text-align: center; font-size: 0.95rem; color: #777; margin-bottom: 2rem; }
    .subject-group { display: flex; gap: 12px; margin-bottom: 1rem; align-items: flex-start; }
    select, input { padding: 10px 12px; border: 1px solid #ccc; border-radius: 6px; font-size: 1rem; width: 100%; }
    select { flex: 2; }
    input[type="number"] { flex: 1; text-align: center; }
    input.error { border-color: #e74c3c; background-color: #fdf2f2; }
    .error-message { color: #e74c3c; font-size: 0.85rem; margin-top: 4px; min-height: 18px; }
    .btn { padding: 12px 24px; font-size: 1.1rem; font-weight: bold; border: none; border-radius: 8px; cursor: pointer; transition: background-color 0.2s; }
    .btn-add { background-color: #eef4ff; color: #0056b3; margin: 1rem 0; display: block; width: 100%; }
    .btn-add:hover { background-color: #dceaff; }
    .btn-save { background-color: #0056b3; color: white; width: 100%; margin-top: 1rem; }
    .btn-save:hover { background-color: #003d82; }
    .back-link { display: block; text-align: center; margin-top: 1rem; color: #0056b3; text-decoration: none; }
    .back-link:hover { text-decoration: underline; }
    @media (max-width: 480px) { .subject-group { flex-direction: column; gap: 8px; } select, input { width: 100%; } }
  </style>
</head>
<body>
  <div class="container">
    <h1>Введи свои баллы ЕГЭ</h1>
    <p class="hint">Баллы можно изменить позже</p>

    <form method="POST" id="scores-form">
      <div id="subjects-container">
        <?php if (empty($scores)): ?>
          <!-- Пусто, добавим через JS -->
        <?php else: ?>
          <?php foreach ($scores as $item): ?>
            <div class="subject-group">
              <select name="subject[]" required>
                <?php
                $subjects = ['Русский язык','Математика (профиль)','Математика (база)','Информатика','Физика','Химия','Биология','История','Обществознание','Литература','География','Иностранный язык (английский и др.)'];
                foreach ($subjects as $subj):
                ?>
                  <option value="<?= e($subj) ?>" <?= $item['subject'] === $subj ? 'selected' : '' ?>><?= e($subj) ?></option>
                <?php endforeach; ?>
              </select>
              <input type="number" name="score[]" min="0" max="100" placeholder="0–100" value="<?= (int)$item['score'] ?>" required>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>

      <button type="button" id="add-subject" class="btn btn-add">➕ Добавить ещё предмет</button>
      <button type="submit" name="save_scores" class="btn btn-save">Сохранить и продолжить</button>
      <a href="dashboard.php" class="back-link">← Вернуться в кабинет</a>
    </form>
  </div>

  <script>
    const subjects = <?= json_encode(['Русский язык','Математика (профиль)','Математика (база)','Информатика','Физика','Химия','Биология','История','Обществознание','Литература','География','Иностранный язык (английский и др.)'], JSON_UNESCAPED_UNICODE) ?>;
    const MAX_SUBJECTS = 5;
    const container = document.getElementById('subjects-container');
    const addButton = document.getElementById('add-subject');

    function addSubjectRow(selectedSubject = '') {
      if (container.children.length >= MAX_SUBJECTS) {
        addButton.disabled = true;
        return;
      }
      const group = document.createElement('div');
      group.className = 'subject-group';
      
      const select = document.createElement('select');
      select.name = 'subject[]';
      select.required = true;
      subjects.forEach(subj => {
        const opt = document.createElement('option');
        opt.value = subj;
        opt.textContent = subj;
        if (subj === selectedSubject) opt.selected = true;
        select.appendChild(opt);
      });
      
      const input = document.createElement('input');
      input.type = 'number';
      input.name = 'score[]';
      input.min = 0;
      input.max = 100;
      input.placeholder = '0–100';
      input.required = true;
      
      group.appendChild(select);
      group.appendChild(input);
      container.appendChild(group);
      
      if (container.children.length >= MAX_SUBJECTS) {
        addButton.disabled = true;
      }
    }

    addButton.addEventListener('click', () => addSubjectRow());

    if (container.children.length === 0) {
      addSubjectRow();
    }
  </script>
</body>
</html>