<?php require __DIR__ . '/includes/init.php';
$u = require_login();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    if (post('action') === 'cancel') {
        q("UPDATE tickets SET status = 'cancel' WHERE id = ? AND user_id = ? AND status = 'new'", [(int)post('id'), $u['id']]);
        redirect('/cabinet.php');
    }
    $name = post('name'); $phone = post('phone');
    if (mb_strlen($name) < 2 || mb_strlen($name) > 80 || !preg_match('/^\+?[0-9 ()-]{10,20}$/', $phone)) $error = 'Проверьте имя и телефон.';
    else { q('UPDATE users SET name = ?, phone = ? WHERE id = ?', [$name, $phone, $u['id']]); redirect('/cabinet.php'); }
}
$tickets = q('SELECT o.*, s.title FROM tickets o JOIN features s ON s.id = o.feature_id WHERE o.user_id = ? ORDER BY o.id DESC', [$u['id']])->fetchAll();
$title = 'Личный кабинет'; require __DIR__ . '/includes/header.php'; ?>
<h1>Здравствуйте, <?= e($u['name']) ?></h1>
<?php if (isset($_GET['sent'])): ?><p class="ok">Обращение отправлено.</p><?php endif ?>
<?php if ($error): ?><p class="alert"><?= e($error) ?></p><?php endif ?>
<h2>Мои обращения</h2>
<?php if (!$tickets): ?><p>Обращений пока нет. <a href="/support.php">Создать первую</a></p><?php else: ?>
<div class="scroll"><table><tr><th>№</th><th>Функция</th><th>Устройство</th><th>Статус</th><th></th></tr>
<?php foreach ($tickets as $o): ?><tr><td><?= (int)$o['id'] ?></td><td><?= e($o['title']) ?></td><td><?= e($o['device']) ?></td><td><span class="status <?= e($o['status']) ?>"><?= STATUSES[$o['status']] ?></span></td>
<td><?php if ($o['status'] === 'new'): ?><form method="post" data-confirm="Отменить обращение?"><?= csrf() ?><input type="hidden" name="action" value="cancel"><input type="hidden" name="id" value="<?= (int)$o['id'] ?>"><button class="link">Отменить</button></form><?php endif ?></td></tr><?php endforeach ?>
</table></div><?php endif ?>
<h2>Профиль</h2>
<form method="post" class="card form"><?= csrf() ?>
<label>Имя<input name="name" value="<?= e($u['name']) ?>" required></label>
<label>Телефон<input name="phone" value="<?= e($u['phone']) ?>" required></label>
<p class="muted">E-mail: <?= e($u['email']) ?></p><button class="btn">Сохранить</button></form>
<?php require __DIR__ . '/includes/footer.php';
