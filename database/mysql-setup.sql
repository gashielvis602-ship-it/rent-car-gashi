CREATE DATABASE IF NOT EXISTS rent_a_car_gashi
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

CREATE USER IF NOT EXISTS 'gashi_app'@'localhost' IDENTIFIED BY 'ChangeThisPassword123!';
GRANT ALL PRIVILEGES ON rent_a_car_gashi.* TO 'gashi_app'@'localhost';
FLUSH PRIVILEGES;
