<?php require __DIR__ . '/includes/init.php';
$u = require_login();
$features = q('SELECT id, title FROM features ORDER BY title')->fetchAll();
$error = '';
$sid = (int)($_POST['feature'] ?? $_GET['feature'] ?? 0);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $device = post('device'); $problem = post('problem');
    if (!in_array($sid, array_map('intval', array_column($features, 'id')), true)) $error = 'Выберите функцию.';
    elseif (mb_strlen($device) < 2 || mb_strlen($device) > 100) $error = 'Укажите устройство (2–100 символов).';
    elseif (mb_strlen($problem) < 10 || mb_strlen($problem) > 1000) $error = 'Опишите вопрос (10–1000 символов).';
    else {
        q('INSERT INTO tickets (user_id, feature_id, device, problem) VALUES (?, ?, ?, ?)', [$u['id'], $sid, $device, $problem]);
        redirect('/cabinet.php?sent=1');
    }
}
$title = 'Поддержка'; require __DIR__ . '/includes/header.php'; ?>
<h1>Обращение в поддержку</h1>
<?php if ($error): ?><p class="alert"><?= e($error) ?></p><?php endif ?>
<form method="post" class="card form"><?= csrf() ?>
  <label>Функция<select name="feature" required><option value="">—</option>
  <?php foreach ($features as $s): ?><option value="<?= (int)$s['id'] ?>"<?= $sid === (int)$s['id'] ? ' selected' : '' ?>><?= e($s['title']) ?></option><?php endforeach ?></select></label>
  <label>Ваше устройство<input name="device" required maxlength="100" value="<?= e(post('device')) ?>"></label>
  <label>Ваш вопрос<textarea name="problem" required minlength="10" maxlength="1000" rows="5"><?= e(post('problem')) ?></textarea></label>
  <button class="btn">Отправить</button>
</form>
<?php require __DIR__ . '/includes/footer.php';
