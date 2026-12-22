<?php require __DIR__ . '/includes/init.php';
$title = 'Вопросы и ответы'; require __DIR__ . '/includes/header.php'; ?>
<h1>Частые вопросы</h1><?php foreach ([
 'Какие файлы поддерживаются?' => 'PDF и изображения.',
 'Можно ли доверять ответам AI?' => 'Проверяйте их по исходному документу.',
 'Есть ли бесплатный тариф?' => 'Да, для заметок и PDF.',
 'Как связаться с поддержкой?' => 'Войдите и отправьте обращение.',
] as $question => $answer): ?><details class="card"><summary><?= $question ?></summary><p><?= $answer ?></p></details><?php endforeach ?>
<?php require __DIR__ . '/includes/footer.php';
