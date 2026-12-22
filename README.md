# Конспектум — запуск
1. Установите XAMPP (или OpenServer), запустите Apache и MySQL.
2. В phpMyAdmin создайте базу `konspektum` (utf8mb4_unicode_ci) и импортируйте `database.sql`.
3. Сайт должен лежать в КОРНЕ (htdocs или отдельный виртуальный хост): ссылки начинаются с «/».
4. При необходимости измените доступы в `includes/config.php`.
5. Зарегистрируйтесь на сайте, затем назначьте себя администратором:
   UPDATE users SET role = 'admin' WHERE email = 'ваш@email';
