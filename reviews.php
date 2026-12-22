<?php require __DIR__ . '/includes/init.php';
$error = ''; $u = user();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf(); $u = require_login();
    $rating = (int)post('rating'); $text = post('text');
    if ($rating < 1 || $rating > 5 || mb_strlen($text) < 10 || mb_strlen($text) > 600) $error = 'Оценка 1–5, текст 10–600 символов.';
    else { q('INSERT INTO reviews (user_id, rating, body) VALUES (?, ?, ?)', [$u['id'], $rating, $text]); redirect('/reviews.php?sent=1'); }
}
$reviews = q('SELECT r.*, u.name FROM reviews r JOIN users u ON u.id = r.user_id WHERE r.approved = 1 ORDER BY r.id DESC')->fetchAll();
$title = 'Отзывы'; require __DIR__ . '/includes/header.php'; ?>
<h1>Отзывы клиентов</h1>
<?php if (isset($_GET['sent'])): ?><p class="ok">Отзыв появится после проверки.</p><?php endif ?>
<?php if (!$reviews): ?><p>Отзывов пока нет.</p><?php endif ?>
<?php foreach ($reviews as $r): ?><blockquote class="card"><b><?= e($r['name']) ?></b> <span class="stars"><?= str_repeat('★', (int)$r['rating']) ?></span><p><?= e($r['body']) ?></p></blockquote><?php endforeach ?>
<?php if ($u): ?><h2>Оставить отзыв</h2><?php if ($error): ?><p class="alert"><?= e($error) ?></p><?php endif ?>
<form method="post" class="card form"><?= csrf() ?><label>Оценка<select name="rating"><option>5</option><option>4</option><option>3</option><option>2</option><option>1</option></select></label>
<label>Текст<textarea name="text" rows="4" required minlength="10" maxlength="600"></textarea></label><button class="btn">Отправить</button></form>
<?php else: ?><p><a href="/login.php">Войдите</a>, чтобы оставить отзыв.</p><?php endif ?>
<?php require __DIR__ . '/includes/footer.php';
