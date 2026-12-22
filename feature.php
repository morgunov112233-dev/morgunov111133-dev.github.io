<?php require __DIR__ . '/includes/init.php';
$s = q('SELECT s.*, c.name AS category FROM features s JOIN categories c ON c.id = s.category_id WHERE s.id = ?', [(int)($_GET['id'] ?? 0)])->fetch();
if (!$s) fail(404);
$title = $s['title']; require __DIR__ . '/includes/header.php'; ?>
<p class="muted"><a href="/features.php">Возможности</a> / <?= e($s['category']) ?></p><h1><?= e($s['title']) ?></h1>
<div class="card"><p><?= e($s['summary']) ?></p><p>Тариф: <b><?= e($s['plan']) ?></b></p>
<a class="btn" href="/support.php?feature=<?= (int)$s['id'] ?>">Задать вопрос</a></div>
<?php require __DIR__ . '/includes/footer.php';
