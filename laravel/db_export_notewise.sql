-- Notewise SQL export
-- Generated: 2026-07-07
-- Import this file in phpMyAdmin or mysql client to recreate schema + sample data

SET FOREIGN_KEY_CHECKS=0;

DROP TABLE IF EXISTS `reminders`;
DROP TABLE IF EXISTS `tasks`;
DROP TABLE IF EXISTS `meetings`;
DROP TABLE IF EXISTS `courses`;
DROP TABLE IF EXISTS `sessions`;
DROP TABLE IF EXISTS `password_reset_tokens`;
DROP TABLE IF EXISTS `users`;

-- users
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) NOT NULL,
  `email` varchar(191) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(191) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- password_reset_tokens (legacy from migration)
CREATE TABLE `password_reset_tokens` (
  `email` varchar(191) NOT NULL,
  `token` varchar(191) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- sessions table (from migration)
CREATE TABLE `sessions` (
  `id` varchar(191) NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- courses
CREATE TABLE `courses` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `name` varchar(191) NOT NULL,
  `code` varchar(50) DEFAULT NULL,
  `semester` varchar(50) DEFAULT NULL,
  `sks` tinyint unsigned NOT NULL DEFAULT '0',
  `jenis` varchar(50) DEFAULT NULL,
  `syarat` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `courses_user_id_index` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- meetings
CREATE TABLE `meetings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `course_id` bigint unsigned NOT NULL,
  `meeting_date` date NOT NULL,
  `day` varchar(20) DEFAULT NULL,
  `topic` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `meetings_course_id_foreign` (`course_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- tasks
CREATE TABLE `tasks` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `course_id` bigint unsigned NOT NULL,
  `meeting_id` bigint unsigned DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `description` text,
  `due_date` date DEFAULT NULL,
  `status` enum('pending','in_progress','done') NOT NULL DEFAULT 'pending',
  `progress` tinyint unsigned NOT NULL DEFAULT '0',
  `reminder_days_before` tinyint unsigned DEFAULT NULL,
  `completed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `tasks_course_id_foreign` (`course_id`),
  KEY `tasks_due_date_index` (`due_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- reminders
CREATE TABLE `reminders` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `task_id` bigint unsigned DEFAULT NULL,
  `send_at` datetime DEFAULT NULL,
  `sent` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Sample data (seeded)

-- users (password blank - set via app or tinker)
INSERT INTO `users` (`id`,`name`,`email`,`password`,`created_at`,`updated_at`) VALUES
(1,'Test User','test@example.com','','2026-07-07 05:25:00','2026-07-07 05:25:00');

-- courses
INSERT INTO `courses` (`id`,`user_id`,`name`,`code`,`semester`,`sks`,`jenis`,`syarat`,`created_at`,`updated_at`) VALUES
(1,1,'Logika Informatika','LOG101','Ganjil 2026',3,'Teori','', '2026-07-07 05:25:00','2026-07-07 05:25:00'),
(2,1,'Algoritma','ALG201','Ganjil 2026',3,'Teori','Logika Informatika','2026-07-07 05:25:00','2026-07-07 05:25:00');

-- tasks (examples)
INSERT INTO `tasks` (`id`,`course_id`,`meeting_id`,`title`,`description`,`due_date`,`status`,`progress`,`reminder_days_before`,`completed_at`,`created_at`,`updated_at`) VALUES
(1,1,NULL,'Tugas Pertama: Baca Bab 1','Baca materi dan ringkas.','2026-07-10','pending',0,1,NULL,'2026-07-07 05:25:00','2026-07-07 05:25:00'),
(2,1,NULL,'Tugas Kedua: Soal Latihan','Kerjakan soal latihan.','2026-07-14','in_progress',50,2,NULL,'2026-07-07 05:25:00','2026-07-07 05:25:00');

-- reminders (none sent)

SET FOREIGN_KEY_CHECKS=1;

-- Notes:
-- - Passwords are intentionally left blank in this dump; set passwords via Laravel Tinker or register a new user.
-- - Adjust timestamps as needed.
-- End of dump
