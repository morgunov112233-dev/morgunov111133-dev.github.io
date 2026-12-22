SET NAMES utf8mb4;
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(80) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  phone VARCHAR(20) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('client','admin') NOT NULL DEFAULT 'client',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(80) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE features (
  id INT AUTO_INCREMENT PRIMARY KEY,
  category_id INT NOT NULL,
  title VARCHAR(120) NOT NULL,
  summary VARCHAR(255) NOT NULL,
  plan VARCHAR(20) NOT NULL,
  FOREIGN KEY (category_id) REFERENCES categories(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE tickets (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  feature_id INT NOT NULL,
  device VARCHAR(100) NOT NULL,
  problem TEXT NOT NULL,
  status ENUM('new','diag','work','ready','done','cancel') NOT NULL DEFAULT 'new',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (feature_id) REFERENCES features(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE reviews (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  rating TINYINT NOT NULL,
  body VARCHAR(600) NOT NULL,
  approved TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
INSERT INTO categories (id, name) VALUES (1,'Заметки и PDF'),(2,'AI-помощник'),(3,'Учёба и работа');
INSERT INTO features (category_id, title, summary, plan) VALUES
(2,'Обсуждение документа','Вопросы по тексту PDF и ответы AI.','Плюс'),
(3,'Учебный план','Расписание подготовки по вашим материалам.','Плюс'),
(3,'Генерация тестов','Вопросы для самопроверки по конспекту.','Плюс'),
(1,'Рукописные заметки','Письмо и рисунки стилусом.','Бесплатно'),
(1,'Пометки в PDF','Выделение и комментарии на страницах.','Бесплатно'),
(1,'Папки и поиск','Порядок в материалах и быстрый поиск.','Бесплатно');
