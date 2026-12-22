<?php require_once __DIR__ . '/includes/init.php';
http_response_code(404);
$title = 'Страница не найдена'; require __DIR__ . '/includes/header.php'; ?>
<section class="hero"><h1>404</h1><p>Страница не найдена</p><a class="btn" href="/index.php">На главную</a></section>
<?php require __DIR__ . '/includes/footer.php';
