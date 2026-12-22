<?php
// Параметры подключения к БД. На хостинге замените на свои.
define('DB_DSN', getenv('TM_DSN') ?: 'mysql:host=localhost;dbname=konspektum;charset=utf8mb4');
define('DB_USER', getenv('TM_USER') ?: 'root');
define('DB_PASS', getenv('TM_PASS') ?: '');
