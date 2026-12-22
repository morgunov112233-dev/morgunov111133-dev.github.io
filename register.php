<?php require __DIR__ . '/includes/init.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $name = post('name'); $email = mb_strtolower(post('email')); $phone = post('phone'); $pass = post('password');
    if (mb_strlen($name) < 2 || mb_strlen($name) > 80) $error = 'Укажите имя.';
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $error = 'Некорректный e-mail.';
    elseif (!preg_match('/^\+?[0-9 ()-]{10,20}$/', $phone)) $error = 'Некорректный телефон.';
    elseif (strlen($pass) < 8) $error = 'Пароль не короче 8 символов.';
    elseif (q('SELECT id FROM users WHERE email = ?', [$email])->fetch()) $error = 'Такой e-mail уже зарегистрирован.';
    else {
        q('INSERT INTO users (name, email, phone, password_hash) VALUES (?, ?, ?, ?)', [$name, $email, $phone, password_hash($pass, PASSWORD_DEFAULT)]);
        session_regenerate_id(true); $_SESSION['uid'] = (int)db()->lastInsertId();
        redirect('/cabinet.php');
    }
}
$title = 'Регистрация'; require __DIR__ . '/includes/header.php'; ?>
<h1>Регистрация</h1><?php if ($error): ?><p class="alert"><?= e($error) ?></p><?php endif ?>
<form method="post" class="card form"><?= csrf() ?>
<label>Имя<input name="name" required value="<?= e(post('name')) ?>"></label>
<label>E-mail<input type="email" name="email" required value="<?= e(post('email')) ?>"></label>
<label>Телефон<input type="tel" name="phone" required value="<?= e(post('phone')) ?>"></label>
<label>Пароль<input type="password" name="password" required minlength="8"></label>
<button class="btn">Создать аккаунт</button></form>
<?php require __DIR__ . '/includes/footer.php';
