<?php require __DIR__ . '/includes/init.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    if (($_SESSION['locked_until'] ?? 0) > time()) $error = 'Слишком много попыток. Подождите минуту.';
    else {
        $row = q('SELECT id, password_hash FROM users WHERE email = ?', [mb_strtolower(post('email'))])->fetch();
        if ($row && password_verify(post('password'), $row['password_hash'])) {
            session_regenerate_id(true); $_SESSION['uid'] = (int)$row['id']; unset($_SESSION['tries']);
            redirect('/cabinet.php');
        }
        $_SESSION['tries'] = ($_SESSION['tries'] ?? 0) + 1;
        if ($_SESSION['tries'] >= 5) { $_SESSION['locked_until'] = time() + 60; $_SESSION['tries'] = 0; }
        $error = 'Неверный e-mail или пароль.';
    }
}
$title = 'Вход'; require __DIR__ . '/includes/header.php'; ?>
<h1>Вход</h1><?php if ($error): ?><p class="alert"><?= e($error) ?></p><?php endif ?>
<form method="post" class="card form"><?= csrf() ?>
<label>E-mail<input type="email" name="email" required></label>
<label>Пароль<input type="password" name="password" required></label>
<button class="btn">Войти</button><p>Нет аккаунта? <a href="/register.php">Регистрация</a></p></form>
<?php require __DIR__ . '/includes/footer.php';
