<?php
require_once 'config.php';
requireAuth();

$user = getCurrentUser();
$scores = getUserScores($user['id']);
$userTotalScore = array_sum(array_column($scores, 'score'));
$universities = [
  ['id'=>1,'name'=>'Удмуртский государственный университет','city'=>'Ижевск','program'=>'Прикладная информатика','passingScore'=>240,'type'=>'budget','chance'=>'high'],
  ['id'=>2,'name'=>'Ижевский государственный технический университет','city'=>'Ижевск','program'=>'Информатика и вычислительная техника','passingScore'=>220,'type'=>'budget','chance'=>'high'],
  ['id'=>3,'name'=>'УдГУ','city'=>'Ижевск','program'=>'Юриспруденция','passingScore'=>270,'type'=>'budget','chance'=>'low'],
  ['id'=>4,'name'=>'Глазовский ГПИ','city'=>'Глазов','program'=>'Психология','passingScore'=>200,'type'=>'paid','chance'=>'medium'],
  ['id'=>5,'name'=>'ИжГТУ','city'=>'Ижевск','program'=>'Машиностроение','passingScore'=>180,'type'=>'budget','chance'=>'high'],
  ['id'=>6,'name'=>'УдГУ','city'=>'Ижевск','program'=>'История','passingScore'=>230,'type'=>'paid','chance'=>'medium'],
];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Подбор вузов</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; }
    body { background-color: #ffffff; color: #333; line-height: 1.6; padding: 1rem; }
    .container { max-width: 1200px; margin: 0 auto; }
    h1 { font-size: 1.8rem; margin: 1.5rem 0; color: #0056b3; text-align: center; }
    .filters-toggle { display: none; background: #0056b3; color: white; border: none; padding: 10px; border-radius: 6px; margin-bottom: 1rem; width: 100%; font-weight: bold; }
    .filters { background: #f9f9f9; padding: 1rem; border-radius: 10px; margin-bottom: 2rem; display: grid; gap: 1rem; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); }
    @media (max-width: 768px) { .filters-toggle { display: block; } .filters.hidden { display: none; } }
    .filter-group label { display: block; font-weight: bold; margin-bottom: 0.4rem; color: #0056b3; }
    .filter-group input, .filter-group select { width: 100%; padding: 8px 10px; border: 1px solid #ccc; border-radius: 6px; font-size: 1rem; }
    .chance-filters { display: flex; gap: 0.8rem; flex-wrap: wrap; }
    .chance-filters label { display: flex; align-items: center; gap: 0.4rem; font-weight: normal; cursor: pointer; }
    .sort-controls { margin-bottom: 1.5rem; display: flex; justify-content: flex-end; gap: 1rem; flex-wrap: wrap; }
    .sort-controls select { padding: 6px 10px; border: 1px solid #ccc; border-radius: 6px; }
    .loading { text-align: center; padding: 2rem; font-style: italic; color: #777; }
    .results { display: grid; gap: 1.5rem; }
    .uni-card { border: 1px solid #e0e0e0; border-radius: 10px; padding: 1.2rem; background: white; box-shadow: 0 2px 6px rgba(0,0,0,0.05); }
    .uni-card h3 { color: #0056b3; margin-bottom: 0.5rem; }
    .program { font-weight: bold; margin: 0.4rem 0; }
    .score-comparison { display: flex; align-items: center; gap: 0.8rem; margin: 0.6rem 0; }
    .user-score, .passing-score { font-size: 0.95rem; }
    .chance-indicator { display: inline-block; width: 10px; height: 10px; border-radius: 50%; margin-right: 0.4rem; }
    .chance-high { background-color: #28a745; } .chance-medium { background-color: #ffc107; } .chance-low { background-color: #dc3545; }
    .chance-label { font-weight: bold; }
    .passing-text { font-size: 0.95rem; }
    .passing-higher { color: #28a745; } .passing-lower { color: #dc3545; }
    .btn-detail { margin-top: 1rem; padding: 8px 16px; background-color: #0056b3; color: white; border: none; border-radius: 6px; cursor: pointer; text-decoration: none; display: inline-block; font-size: 0.95rem; }
    .btn-detail:hover { background-color: #003d82; }
    .back-link { display: block; text-align: center; margin: 1rem 0; color: #0056b3; text-decoration: none; }
    .back-link:hover { text-decoration: underline; }
  </style>
</head>
<body>
  <div class="container">
    <h1>Подбор вузов по направлению</h1>
    <p style="text-align:center; color:#666;">Ваши баллы: <strong><?= $userTotalScore ?></strong></p>

    <button class="filters-toggle" id="toggle-filters">Меню фильтров</button>

    <div class="filters" id="filters">
      <div class="filter-group">
        <label for="city">Город</label>
        <select id="city">
          <option value="">Любой</option>
          <option value="Ижевск">Ижевск</option>
          <option value="Воткинск">Воткинск</option>
          <option value="Глазов">Глазов</option>
          <option value="Сарапул">Сарапул</option>
        </select>
      </div>
      <div class="filter-group">
        <label for="program">Направление подготовки</label>
        <input type="text" id="program" placeholder="Например, «Информатика»" />
      </div>
      <div class="filter-group">
        <label>Уровень шансов</label>
        <div class="chance-filters">
          <label><input type="checkbox" value="high" checked> Высокие</label>
          <label><input type="checkbox" value="medium" checked> Средние</label>
          <label><input type="checkbox" value="low" checked> Низкие</label>
        </div>
      </div>
      <div class="filter-group">
        <label>Тип обучения</label>
        <div class="chance-filters">
          <label><input type="checkbox" id="budget" checked> Бюджет</label>
          <label><input type="checkbox" id="paid" checked> Платное</label>
        </div>
      </div>
    </div>

    <div class="sort-controls">
      <label>
        Сортировать по:
        <select id="sort-by">
          <option value="chance">Шансам</option>
          <option value="score">Проходному баллу</option>
          <option value="name">Названию</option>
        </select>
      </label>
    </div>

    <div id="results-container">
      <div class="loading">Поиск подходящих вузов...</div>
    </div>
    
    <a href="dashboard.php" class="back-link">← Вернуться в кабинет</a>
  </div>

  <script>
    const universities = <?= json_encode($universities, JSON_UNESCAPED_UNICODE) ?>;
    const userTotalScore = <?= $userTotalScore ?>;

    const filters = document.getElementById('filters');
    const toggleBtn = document.getElementById('toggle-filters');
    const resultsContainer = document.getElementById('results-container');
    const programInput = document.getElementById('program');
    const citySelect = document.getElementById('city');
    const chanceCheckboxes = document.querySelectorAll('.chance-filters input[type="checkbox"]:not(#budget):not(#paid)');
    const budgetCheck = document.getElementById('budget');
    const paidCheck = document.getElementById('paid');
    const sortBy = document.getElementById('sort-by');

    toggleBtn?.addEventListener('click', () => filters.classList.toggle('hidden'));

    let searchTimeout;
    programInput.addEventListener('input', () => {
      clearTimeout(searchTimeout);
      searchTimeout = setTimeout(applyFilters, 300);
    });

    [citySelect, budgetCheck, paidCheck, sortBy, ...Array.from(chanceCheckboxes)].forEach(el => 
      el.addEventListener('change', applyFilters)
    );

    function applyFilters() {
      let filtered = [...universities];

      const city = citySelect.value.trim();
      if (city) filtered = filtered.filter(u => u.city === city);

      const query = programInput.value.trim().toLowerCase();
      if (query) filtered = filtered.filter(u => u.program.toLowerCase().includes(query));

      const budget = budgetCheck.checked;
      const paid = paidCheck.checked;
      filtered = filtered.filter(u => {
        if (u.type === 'budget') return budget;
        if (u.type === 'paid') return paid;
        return false;
      });

      const selectedChances = Array.from(chanceCheckboxes).filter(cb => cb.checked).map(cb => cb.value);
      filtered = filtered.filter(u => selectedChances.includes(u.chance));

      const sortKey = sortBy.value;
      if (sortKey === 'chance') {
        const order = { high: 3, medium: 2, low: 1 };
        filtered.sort((a, b) => order[b.chance] - order[a.chance]);
      } else if (sortKey === 'score') {
        filtered.sort((a, b) => b.passingScore - a.passingScore);
      } else if (sortKey === 'name') {
        filtered.sort((a, b) => a.name.localeCompare(b.name));
      }

      renderResults(filtered);
    }

    function renderResults(list) {
      if (list.length === 0) {
        resultsContainer.innerHTML = '<div class="loading">Ничего не найдено по вашим фильтрам</div>';
        return;
      }

      resultsContainer.innerHTML = '';
      list.forEach(item => {
        const diff = userTotalScore - item.passingScore;
        const passingClass = diff >= 0 ? 'passing-higher' : 'passing-lower';
        const passingText = diff >= 0 ? `на ${diff} баллов выше` : `на ${Math.abs(diff)} баллов ниже`;
        const chanceClasses = { high: 'chance-high', medium: 'chance-medium', low: 'chance-low' };
        const chanceText = { high: 'Высокие', medium: 'Средние', low: 'Низкие' };

        const card = document.createElement('div');
        card.className = 'uni-card';
        card.innerHTML = `
          <h3>${item.name}</h3>
          <div class="program">${item.program}</div>
          <div class="score-comparison">
            <span class="user-score">Ваши баллы: <strong>${userTotalScore}</strong></span>
            <span class="passing-text ${passingClass}">Проходной: ${item.passingScore} (${passingText})</span>
          </div>
          <div>
            <span class="chance-indicator ${chanceClasses[item.chance]}"></span>
            <span class="chance-label">${chanceText[item.chance]} шансы</span>
          </div>
          <button class="btn-detail" onclick="alert('Страница вуза в разработке')">Подробнее</button>
        `;
        resultsContainer.appendChild(card);
      });
    }

    setTimeout(applyFilters, 300);
  </script>
</body>
</html>