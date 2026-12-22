<?php $u = user(); $here = ltrim($_SERVER['SCRIPT_NAME'], '/');
$menu = ['index.php' => 'Главная', 'features.php' => 'Возможности', 'pricing.php' => 'Тарифы', 'download.php' => 'Скачать', 'support.php' => 'Поддержка', 'about.php' => 'О приложении', 'reviews.php' => 'Отзывы', 'faq.php' => 'Вопросы']; ?>
<!doctype html>
<html lang="ru">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title ?? 'AI-блокнот') ?> · Конспектум</title>
<link rel="stylesheet" href="/assets/style.css">
<script src="/assets/app.js" defer></script>
</head>
<body>
<header class="top"><div class="wrap bar">
  <a class="logo" href="/index.php">Конспек<span>тум</span></a>
  <button class="burger" aria-label="Меню" aria-expanded="false">☰</button>
  <nav>
    <?php foreach ($menu as $file => $name): ?><a href="/<?= $file ?>"<?= $here === $file ? ' class="on"' : '' ?>><?= $name ?></a><?php endforeach ?>
    <?php if ($u): ?>
      <a href="/cabinet.php">Кабинет</a>
      <?php if ($u['role'] === 'admin'): ?><a href="/admin/index.php">Админ</a><?php endif ?>
      <form method="post" action="/logout.php"><?= csrf() ?><button class="link">Выйти</button></form>
    <?php else: ?><a class="btn small" href="/login.php">Войти</a><?php endif ?>
  </nav>
</div></header>
<main class="wrap">
