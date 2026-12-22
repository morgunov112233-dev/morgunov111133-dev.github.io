<?php require dirname(__DIR__) . '/includes/init.php';
require_admin();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf(); $id = (int)post('id');
    if (post('action') === 'status' && isset(STATUSES[post('status')])) q('UPDATE tickets SET status = ? WHERE id = ?', [post('status'), $id]);
    if (post('action') === 'approve') q('UPDATE reviews SET approved = 1 WHERE id = ?', [$id]);
    if (post('action') === 'delete_review') q('DELETE FROM reviews WHERE id = ?', [$id]);
    if (post('action') === 'plan' && in_array(post('plan'), ['Бесплатно', 'Плюс'], true)) q('UPDATE features SET plan = ? WHERE id = ?', [post('plan'), $id]);
    redirect('/admin/index.php');
}
$tickets = q('SELECT o.*, s.title, u.name, u.phone FROM tickets o JOIN features s ON s.id = o.feature_id JOIN users u ON u.id = o.user_id ORDER BY o.id DESC')->fetchAll();
$reviews = q('SELECT * FROM reviews WHERE approved = 0')->fetchAll();
$features = q('SELECT * FROM features ORDER BY title')->fetchAll();
$title = 'Админ-панель'; require dirname(__DIR__) . '/includes/header.php'; ?>
<h1>Админ-панель</h1><h2>Обращения</h2>
<div class="scroll"><table><tr><th>№</th><th>Клиент</th><th>Функция и устройство</th><th>Вопрос</th><th>Статус</th></tr>
<?php foreach ($tickets as $o): ?><tr><td><?= (int)$o['id'] ?></td><td><?= e($o['name']) ?><br><?= e($o['phone']) ?></td><td><?= e($o['title']) ?><br><?= e($o['device']) ?></td><td><?= e($o['problem']) ?></td>
<td><form method="post"><?= csrf() ?><input type="hidden" name="action" value="status"><input type="hidden" name="id" value="<?= (int)$o['id'] ?>"><select name="status"><?php foreach (STATUSES as $k => $v): ?><option value="<?= $k ?>"<?= $k === $o['status'] ? ' selected' : '' ?>><?= $v ?></option><?php endforeach ?></select><button class="btn small">OK</button></form></td></tr><?php endforeach ?></table></div>
<h2>Отзывы на проверке</h2><?php if (!$reviews): ?><p>Нет новых отзывов.</p><?php endif ?>
<?php foreach ($reviews as $r): ?><div class="card"><p><?= e($r['body']) ?></p><?php foreach (['approve' => 'Опубликовать', 'delete_review' => 'Удалить'] as $a => $label): ?><form method="post" class="inline"><?= csrf() ?><input type="hidden" name="action" value="<?= $a ?>"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button class="btn small"><?= $label ?></button></form> <?php endforeach ?></div><?php endforeach ?>
<h2>Тарифы функций</h2><?php foreach ($features as $s): ?><form method="post" class="price"><?= csrf() ?><input type="hidden" name="action" value="plan"><input type="hidden" name="id" value="<?= (int)$s['id'] ?>"><span><?= e($s['title']) ?></span><select name="plan"><?php foreach (['Бесплатно', 'Плюс'] as $p): ?><option<?= $p === $s['plan'] ? ' selected' : '' ?>><?= $p ?></option><?php endforeach ?></select><button class="btn small">Сохранить</button></form><?php endforeach ?>
<?php require dirname(__DIR__) . '/includes/footer.php';
