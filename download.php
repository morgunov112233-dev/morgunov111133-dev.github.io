<?php require __DIR__ . '/includes/init.php';
$title = 'Скачать'; require __DIR__ . '/includes/header.php'; ?>
<h1>Скачать Конспектум</h1><div class="grid"><?php foreach (['Android' => 'Android 10 и новее', 'iOS' => 'iOS 16 и новее', 'Веб-версия' => 'Современный браузер'] as $name => $req): ?>
<article class="card"><h3><?= $name ?></h3><p><?= $req ?></p><span class="muted">Учебный проект: файл не загружается</span></article><?php endforeach ?></div>
<?php require __DIR__ . '/includes/footer.php';
