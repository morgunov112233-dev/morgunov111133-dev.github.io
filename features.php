<?php require __DIR__ . '/includes/init.php';
$cats = q('SELECT * FROM categories ORDER BY id')->fetchAll();
$cat = (int)($_GET['cat'] ?? 0);
$list = $cat ? q('SELECT * FROM features WHERE category_id = ? ORDER BY title', [$cat])->fetchAll() : q('SELECT * FROM features ORDER BY title')->fetchAll();
$title = 'Возможности'; require __DIR__ . '/includes/header.php'; ?>
<h1>Возможности</h1>
<p class="chips"><a href="/features.php"<?= !$cat ? ' class="on"' : '' ?>>Все</a>
<?php foreach ($cats as $c): ?><a href="?cat=<?= (int)$c['id'] ?>"<?= $cat === (int)$c['id'] ? ' class="on"' : '' ?>><?= e($c['name']) ?></a><?php endforeach ?></p>
<input type="search" id="search" placeholder="Поиск по возможностям">
<div class="grid"><?php foreach ($list as $s): ?>
  <article class="card item"><h3><?= e($s['title']) ?></h3><p><?= e($s['summary']) ?></p><b><?= e($s['plan']) ?></b><a href="/feature.php?id=<?= (int)$s['id'] ?>">Подробнее</a></article>
<?php endforeach ?></div>
<?php require __DIR__ . '/includes/footer.php';
