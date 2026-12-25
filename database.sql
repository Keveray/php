-- Выполнить в phpMyAdmin после create_db.php, create_user.php, create_tbl.php.
USE MySiteDB;
SET NAMES utf8mb4;

CREATE TABLE authors (
    id SMALLINT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    login VARCHAR(10) NOT NULL,
    password VARCHAR(10) NOT NULL,
    rights ENUM('u', 'a') NOT NULL DEFAULT 'u'
) ENGINE=InnoDB;

CREATE TABLE comments (
    id SMALLINT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    created DATE NOT NULL,
    author_id SMALLINT NOT NULL,
    comment VARCHAR(255) NOT NULL,
    art_id SMALLINT NOT NULL,
    FOREIGN KEY (art_id) REFERENCES notes(id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (author_id) REFERENCES authors(id)
        ON DELETE RESTRICT ON UPDATE RESTRICT
) ENGINE=InnoDB;

INSERT INTO authors (login, password, rights) VALUES
('anna', 'anna', 'u'), ('ivan', 'ivan', 'u');
INSERT INTO notes (created, title, article) VALUES
('2026-11-20', 'Поездка в Рим', 'Прогулка по центру Рима и посещение Колизея.'),
('2026-11-21', 'Прогулка по Парижу', 'Набережная Сены и вечерний вид на Эйфелеву башню.'),
('2026-11-22', 'Выходные в Москве', 'Прогулка по Красной площади.');
INSERT INTO comments (created, author_id, comment, art_id) VALUES
('2026-11-23', 1, 'Интересный маршрут!', 1),
('2026-11-24', 2, 'Тоже хочу посетить Колизей.', 1),
('2026-11-24', 1, 'Красивый город.', 2);
