<?php require_once __DIR__ . '/includes/init.php';
http_response_code(403);
$title = 'Доступ запрещён'; require __DIR__ . '/includes/header.php'; ?>
<section class="hero"><h1>403</h1><p>Доступ запрещён</p><a class="btn" href="/index.php">На главную</a></section>
<?php require __DIR__ . '/includes/footer.php';
