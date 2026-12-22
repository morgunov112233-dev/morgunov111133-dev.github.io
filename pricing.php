<?php require __DIR__ . '/includes/init.php';
$title = 'Тарифы'; require __DIR__ . '/includes/header.php';
$features = q('SELECT title, plan FROM features ORDER BY id')->fetchAll(); ?>
<h1>Тарифы</h1><div class="grid"><article class="card"><h3>Бесплатно</h3><p>Заметки и работа с PDF.</p><b>0 ₽</b></article>
<article class="card"><h3>Плюс</h3><p>Всё бесплатное и функции AI.</p><b>299 ₽ в месяц</b></article></div>
<h2>Что входит</h2><div class="scroll"><table><tr><th>Функция</th><th>Тариф</th></tr><?php foreach ($features as $f): ?><tr><td><?= e($f['title']) ?></td><td><?= e($f['plan']) ?></td></tr><?php endforeach ?></table></div>
<p class="muted">Цены условные, оплата не принимается.</p>
<?php require __DIR__ . '/includes/footer.php';
