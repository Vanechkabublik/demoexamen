CREATE DATABASE IF NOT EXISTS `db_demo_2025`
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `db_demo_2025`;

SET NAMES utf8mb4;

CREATE TABLE `pay` (
    `id_pay` INT(11) NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(30) NOT NULL,
    PRIMARY KEY (`id_pay`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `role` (
    `id_role` INT(11) NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(50) NOT NULL,
    PRIMARY KEY (`id_role`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `service` (
    `id_service` INT(11) NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(50) NOT NULL,
    PRIMARY KEY (`id_service`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `status` (
    `id_status` INT(11) NOT NULL AUTO_INCREMENT,
    `code` VARCHAR(50) NOT NULL,
    `status` VARCHAR(50) NOT NULL,
    PRIMARY KEY (`id_status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `user` (
    `id_user` INT(11) NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(50) NOT NULL,
    `surname` VARCHAR(50) NOT NULL,
    `patronymic` VARCHAR(50) NOT NULL,
    `login` VARCHAR(50) NOT NULL,
    `phone` VARCHAR(17) NOT NULL,
    `email` VARCHAR(50) NOT NULL,
    `password` VARCHAR(50) NOT NULL,
    `id_role` INT(11) NOT NULL,
    PRIMARY KEY (`id_user`),
    UNIQUE KEY `user_login` (`login`),
    FOREIGN KEY (`id_role`) REFERENCES `role` (`id_role`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `application` (
    `id_application` INT(11) NOT NULL AUTO_INCREMENT,
    `id_user` INT(11) NOT NULL,
    `id_pay` INT(11) NOT NULL,
    `id_service` INT(11) NOT NULL,
    `id_status` INT(11) NOT NULL,
    `status_info` TEXT,
    `description` TEXT,
    `date` DATE NOT NULL,
    `time` TIME NOT NULL,
    `phone` VARCHAR(17) NOT NULL,
    `address` VARCHAR(200) NOT NULL,
    PRIMARY KEY (`id_application`),
    FOREIGN KEY (`id_user`) REFERENCES `user` (`id_user`),
    FOREIGN KEY (`id_pay`) REFERENCES `pay` (`id_pay`),
    FOREIGN KEY (`id_service`) REFERENCES `service` (`id_service`),
    FOREIGN KEY (`id_status`) REFERENCES `status` (`id_status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

START TRANSACTION;

INSERT INTO `pay` (`id_pay`, `name`) VALUES
    (1, 'Наличные'),
    (2, 'Банковская карта');

INSERT INTO `role` (`id_role`, `name`) VALUES
    (1, 'user'),
    (2, 'admin');

INSERT INTO `service` (`id_service`, `name`) VALUES
    (1, 'Иная услуга'),
    (2, 'Общий клининг'),
    (3, 'Генеральная уборка'),
    (4, 'Послестроительная уборка'),
    (5, 'Химчистка ковров и мебели');

INSERT INTO `status` (`id_status`, `code`, `status`) VALUES
    (1, 'new', 'Новая'),
    (2, 'canceled', 'Отменена'),
    (3, 'confirmed', 'Выполнена'),
    (4, 'process', 'В работе');

INSERT INTO `user` (`name`, `surname`, `patronymic`, `login`, `phone`, `email`, `password`, `id_role`) VALUES
    ('admin', 'admin', 'admin', 'adminka', '+7(999)-999-99-99', 'admin@admin.ru', 'password', 2);

COMMIT;
