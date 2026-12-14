-- ============================================================================
-- LANTANG.COM - Database Schema Split
-- File   : 00_FULL_DATABASE_SCHEMA.sql
-- Isi    : 57 tabel lengkap + 86 foreign key (struktur saja, tanpa data)
-- Sumber : lantang_db @ 127.0.0.1:3309 (MySQL Community Server 9.7.4)
-- Dibuat : 2026-11-16
-- Catatan: File referensi/pemulihan struktur. Tabel dibuat tanpa FK, lalu FK
--           ditambahkan di bagian akhir agar urutan import tidak menjadi masalah.
-- ============================================================================

SET NAMES utf8mb4;
SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0;
SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO';

-- ===== MODUL: 01_USER_AUTHENTICATION.sql - Autentikasi & Otorisasi Pengguna =====

CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(140) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `username` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `bio` varchar(1000) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `job_title` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `social_links` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `avatar_media_id` bigint unsigned DEFAULT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `suspended_at` timestamp NULL DEFAULT NULL,
  `suspension_reason` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_login_at` timestamp NULL DEFAULT NULL,
  `last_login_ip_hash` char(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  UNIQUE KEY `users_slug_unique` (`slug`),
  UNIQUE KEY `users_username_unique` (`username`),
  KEY `users_status_index` (`status`),
  KEY `users_avatar_media_id_foreign` (`avatar_media_id`),
  CONSTRAINT `users_chk_1` CHECK (json_valid(`social_links`))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `user_profiles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `date_of_birth` date DEFAULT NULL,
  `gender` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `city` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `province` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Indonesia',
  `postal_code` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `website` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `social_links` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `emergency_contact_name` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `emergency_contact_phone` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `verified_identity_at` timestamp NULL DEFAULT NULL,
  `verified_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_profiles_user_id_unique` (`user_id`),
  KEY `user_profiles_verified_by_foreign` (`verified_by`),
  KEY `user_profiles_city_index` (`city`),
  KEY `user_profiles_province_index` (`province`),
  CONSTRAINT `user_profiles_chk_1` CHECK (json_valid(`social_links`))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `roles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `permissions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `model_has_roles` (
  `role_id` bigint unsigned NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `model_has_permissions` (
  `permission_id` bigint unsigned NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `role_has_permissions` (
  `permission_id` bigint unsigned NOT NULL,
  `role_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`permission_id`,`role_id`),
  KEY `role_has_permissions_role_id_foreign` (`role_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `login_attempts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `email` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_hash` char(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `successful` tinyint(1) NOT NULL DEFAULT '0',
  `failure_reason` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `attempted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `login_attempts_user_id_foreign` (`user_id`),
  KEY `login_attempts_email_attempted_at_index` (`email`,`attempted_at`),
  KEY `login_attempts_ip_hash_attempted_at_index` (`ip_hash`,`attempted_at`),
  KEY `login_attempts_successful_attempted_at_index` (`successful`,`attempted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `email_verifications` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `email` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token_hash` char(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `verified_at` timestamp NULL DEFAULT NULL,
  `ip_hash` char(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `email_verifications_user_id_verified_at_index` (`user_id`,`verified_at`),
  KEY `email_verifications_email_index` (`email`),
  KEY `email_verifications_token_hash_index` (`token_hash`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===== MODUL: 02_NEWS_EDITORIAL.sql - Editorial Berita & Artikel =====

CREATE TABLE `articles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `author_id` bigint unsigned NOT NULL,
  `category_id` bigint unsigned NOT NULL,
  `featured_image_id` bigint unsigned DEFAULT NULL,
  `og_image_id` bigint unsigned DEFAULT NULL,
  `assigned_editor_id` bigint unsigned DEFAULT NULL,
  `approved_by` bigint unsigned DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `type` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'news',
  `status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(280) COLLATE utf8mb4_unicode_ci NOT NULL,
  `excerpt` text COLLATE utf8mb4_unicode_ci,
  `body` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `source` text COLLATE utf8mb4_unicode_ci,
  `disclosure` text COLLATE utf8mb4_unicode_ci,
  `is_featured` tinyint(1) NOT NULL DEFAULT '0',
  `is_breaking` tinyint(1) NOT NULL DEFAULT '0',
  `reading_time` smallint unsigned NOT NULL DEFAULT '0',
  `view_count` bigint unsigned NOT NULL DEFAULT '0',
  `meta_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_description` varchar(320) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `canonical_url` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `robots` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'index,follow',
  `allow_comments` tinyint(1) NOT NULL DEFAULT '0',
  `language` char(5) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'id',
  `submitted_at` timestamp NULL DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `published_at` timestamp NULL DEFAULT NULL,
  `lock_version` int unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `articles_uuid_unique` (`uuid`),
  UNIQUE KEY `articles_slug_unique` (`slug`),
  KEY `articles_featured_image_id_foreign` (`featured_image_id`),
  KEY `articles_og_image_id_foreign` (`og_image_id`),
  KEY `articles_approved_by_foreign` (`approved_by`),
  KEY `articles_created_by_foreign` (`created_by`),
  KEY `articles_updated_by_foreign` (`updated_by`),
  KEY `articles_status_published_at_index` (`status`,`published_at`),
  KEY `articles_category_id_status_published_at_index` (`category_id`,`status`,`published_at`),
  KEY `articles_author_id_status_published_at_index` (`author_id`,`status`,`published_at`),
  KEY `articles_type_status_published_at_index` (`type`,`status`,`published_at`),
  KEY `articles_is_featured_status_published_at_index` (`is_featured`,`status`,`published_at`),
  KEY `articles_assigned_editor_id_status_index` (`assigned_editor_id`,`status`),
  FULLTEXT KEY `articles_title_excerpt_body_fulltext` (`title`,`excerpt`,`body`),
  CONSTRAINT `chk_articles_status` CHECK ((`status` in (_utf8mb4'draft',_utf8mb4'submitted',_utf8mb4'under_review',_utf8mb4'revision_required',_utf8mb4'resubmitted',_utf8mb4'approved',_utf8mb4'scheduled',_utf8mb4'published',_utf8mb4'rejected',_utf8mb4'archived'))),
  CONSTRAINT `chk_articles_type` CHECK ((`type` in (_utf8mb4'news',_utf8mb4'opinion',_utf8mb4'contributor',_utf8mb4'advertorial',_utf8mb4'sastra'))),
  CONSTRAINT `chk_articles_view_count` CHECK ((`view_count` >= 0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `article_authors` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `article_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `role` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'author',
  `sort_order` smallint unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `article_authors_article_id_user_id_role_unique` (`article_id`,`user_id`,`role`),
  KEY `article_authors_user_id_index` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `article_submissions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `article_id` bigint unsigned NOT NULL,
  `cycle_no` int unsigned NOT NULL,
  `submitted_by` bigint unsigned DEFAULT NULL,
  `assigned_editor_id` bigint unsigned DEFAULT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'open',
  `submitted_at` timestamp NULL DEFAULT NULL,
  `approval_recommended_at` timestamp NULL DEFAULT NULL,
  `resolved_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `article_submissions_article_id_cycle_no_unique` (`article_id`,`cycle_no`),
  KEY `article_submissions_submitted_by_foreign` (`submitted_by`),
  KEY `article_submissions_status_submitted_at_index` (`status`,`submitted_at`),
  KEY `article_submissions_assigned_editor_id_index` (`assigned_editor_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `article_assignments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `article_id` bigint unsigned NOT NULL,
  `editor_id` bigint unsigned NOT NULL,
  `assigned_by` bigint unsigned DEFAULT NULL,
  `assigned_at` timestamp NULL DEFAULT NULL,
  `unassigned_at` timestamp NULL DEFAULT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `article_assignments_assigned_by_foreign` (`assigned_by`),
  KEY `article_assignments_article_id_status_index` (`article_id`,`status`),
  KEY `article_assignments_editor_id_status_index` (`editor_id`,`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `article_approvals` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `article_id` bigint unsigned NOT NULL,
  `submission_id` bigint unsigned DEFAULT NULL,
  `stage` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `approver_id` bigint unsigned DEFAULT NULL,
  `decision` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `decided_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `article_approvals_submission_id_foreign` (`submission_id`),
  KEY `article_approvals_article_id_stage_decided_at_index` (`article_id`,`stage`,`decided_at`),
  KEY `article_approvals_approver_id_index` (`approver_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `article_reviews` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `article_id` bigint unsigned NOT NULL,
  `submission_id` bigint unsigned DEFAULT NULL,
  `reviewer_id` bigint unsigned DEFAULT NULL,
  `action` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `from_status` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `to_status` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `reason_code` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `article_reviews_submission_id_foreign` (`submission_id`),
  KEY `article_reviews_article_id_created_at_index` (`article_id`,`created_at`),
  KEY `article_reviews_reviewer_id_created_at_index` (`reviewer_id`,`created_at`),
  KEY `article_reviews_action_created_at_index` (`action`,`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `article_revisions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `article_id` bigint unsigned NOT NULL,
  `revision_no` int unsigned NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `excerpt` text COLLATE utf8mb4_unicode_ci,
  `body` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `category_id` bigint unsigned DEFAULT NULL,
  `tags` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `meta` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `changed_by` bigint unsigned DEFAULT NULL,
  `change_summary` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `article_revisions_article_id_revision_no_unique` (`article_id`,`revision_no`),
  KEY `article_revisions_category_id_foreign` (`category_id`),
  KEY `article_revisions_changed_by_foreign` (`changed_by`),
  KEY `article_revisions_article_id_created_at_index` (`article_id`,`created_at`),
  CONSTRAINT `article_revisions_chk_1` CHECK (json_valid(`tags`)),
  CONSTRAINT `article_revisions_chk_2` CHECK (json_valid(`meta`))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `article_status_history` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `article_id` bigint unsigned NOT NULL,
  `from_status` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `to_status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `changed_by` bigint unsigned DEFAULT NULL,
  `reason_code` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `article_status_history_article_id_created_at_index` (`article_id`,`created_at`),
  KEY `article_status_history_changed_by_index` (`changed_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `article_sources` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `article_id` bigint unsigned NOT NULL,
  `name` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `url` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `source_type` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'secondary',
  `accessed_at` timestamp NULL DEFAULT NULL,
  `sort_order` smallint unsigned NOT NULL DEFAULT '0',
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `article_sources_article_id_sort_order_index` (`article_id`,`sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `article_media` (
  `article_id` bigint unsigned NOT NULL,
  `media_id` bigint unsigned NOT NULL,
  `role` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'gallery',
  `sort_order` smallint unsigned NOT NULL DEFAULT '0',
  `caption` text COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`article_id`,`media_id`,`role`),
  KEY `article_media_media_id_index` (`media_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `article_related` (
  `article_id` bigint unsigned NOT NULL,
  `related_article_id` bigint unsigned NOT NULL,
  `sort_order` smallint unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`article_id`,`related_article_id`),
  KEY `article_related_related_article_id_index` (`related_article_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `article_views` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `article_id` bigint unsigned NOT NULL,
  `view_date` date NOT NULL,
  `visitor_hash` char(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `referrer_host` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `article_views_article_id_visitor_hash_view_date_unique` (`article_id`,`visitor_hash`,`view_date`),
  KEY `article_views_article_id_view_date_index` (`article_id`,`view_date`),
  KEY `article_views_view_date_index` (`view_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `article_daily_stats` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `article_id` bigint unsigned NOT NULL,
  `date` date NOT NULL,
  `views` bigint unsigned NOT NULL DEFAULT '0',
  `unique_visitors` bigint unsigned NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `article_daily_stats_article_id_date_unique` (`article_id`,`date`),
  KEY `article_daily_stats_date_index` (`date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `article_reports` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `article_id` bigint unsigned NOT NULL,
  `reporter_id` bigint unsigned DEFAULT NULL,
  `reason` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `details` text COLLATE utf8mb4_unicode_ci,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'new',
  `handled_by` bigint unsigned DEFAULT NULL,
  `handled_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `article_reports_article_id_foreign` (`article_id`),
  KEY `article_reports_reporter_id_foreign` (`reporter_id`),
  KEY `article_reports_handled_by_foreign` (`handled_by`),
  KEY `article_reports_status_created_at_index` (`status`,`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===== MODUL: 03_CATEGORIES_TAGS.sql - Kategori & Tag =====

CREATE TABLE `categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `parent_id` bigint unsigned DEFAULT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `color` char(7) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_order` smallint unsigned NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `show_in_menu` tinyint(1) NOT NULL DEFAULT '0',
  `meta_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_description` varchar(320) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_slug_unique` (`slug`),
  KEY `categories_is_active_sort_order_index` (`is_active`,`sort_order`),
  KEY `categories_parent_id_index` (`parent_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `tags` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `tags_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `article_category` (
  `article_id` bigint unsigned NOT NULL,
  `category_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`article_id`,`category_id`),
  KEY `article_category_category_id_index` (`category_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `article_tag` (
  `article_id` bigint unsigned NOT NULL,
  `tag_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`article_id`,`tag_id`),
  KEY `article_tag_tag_id_index` (`tag_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===== MODUL: 04_MEDIA_MANAGEMENT.sql - Manajemen Media =====

CREATE TABLE `media` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `disk` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'local',
  `directory` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `filename` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `original_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mime_type` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `extension` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `size_bytes` bigint unsigned NOT NULL DEFAULT '0',
  `width` int unsigned DEFAULT NULL,
  `height` int unsigned DEFAULT NULL,
  `alt_text` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `caption` text COLLATE utf8mb4_unicode_ci,
  `credit` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `focal_point` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `conversions` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `checksum` char(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `uploaded_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `folder_id` bigint unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `media_uuid_unique` (`uuid`),
  KEY `media_uploaded_by_index` (`uploaded_by`),
  KEY `media_mime_type_index` (`mime_type`),
  KEY `media_checksum_index` (`checksum`),
  KEY `media_folder_id_foreign` (`folder_id`),
  CONSTRAINT `media_chk_1` CHECK (json_valid(`focal_point`)),
  CONSTRAINT `media_chk_2` CHECK (json_valid(`conversions`))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `media_folders` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `parent_id` bigint unsigned DEFAULT NULL,
  `name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(140) COLLATE utf8mb4_unicode_ci NOT NULL,
  `path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `media_folders_slug_unique` (`slug`),
  KEY `media_folders_created_by_foreign` (`created_by`),
  KEY `media_folders_parent_id_index` (`parent_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===== MODUL: 05_READER_INTERACTION.sql - Interaksi Pembaca =====

CREATE TABLE `comments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `article_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `parent_id` bigint unsigned DEFAULT NULL,
  `author_name` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `author_email` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `body` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `ip_hash` char(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `approved_by` bigint unsigned DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `comments_user_id_foreign` (`user_id`),
  KEY `comments_approved_by_foreign` (`approved_by`),
  KEY `comments_article_id_status_created_at_index` (`article_id`,`status`,`created_at`),
  KEY `comments_parent_id_index` (`parent_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `comment_reports` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `comment_id` bigint unsigned NOT NULL,
  `reporter_id` bigint unsigned DEFAULT NULL,
  `reason` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `details` text COLLATE utf8mb4_unicode_ci,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'new',
  `handled_by` bigint unsigned DEFAULT NULL,
  `handled_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `comment_reports_comment_id_foreign` (`comment_id`),
  KEY `comment_reports_reporter_id_foreign` (`reporter_id`),
  KEY `comment_reports_handled_by_foreign` (`handled_by`),
  KEY `comment_reports_status_created_at_index` (`status`,`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `contact_messages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `type` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'contact',
  `name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subject` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `article_id` bigint unsigned DEFAULT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'new',
  `handled_by` bigint unsigned DEFAULT NULL,
  `admin_notes` text COLLATE utf8mb4_unicode_ci,
  `resolved_at` timestamp NULL DEFAULT NULL,
  `ip_hash` char(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `contact_messages_handled_by_foreign` (`handled_by`),
  KEY `contact_messages_status_created_at_index` (`status`,`created_at`),
  KEY `contact_messages_type_created_at_index` (`type`,`created_at`),
  KEY `contact_messages_article_id_index` (`article_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `correction_requests` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `article_id` bigint unsigned NOT NULL,
  `requester_name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `requester_email` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `requester_phone` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `requested_changes` text COLLATE utf8mb4_unicode_ci,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'new',
  `handled_by` bigint unsigned DEFAULT NULL,
  `admin_notes` text COLLATE utf8mb4_unicode_ci,
  `resolved_at` timestamp NULL DEFAULT NULL,
  `ip_hash` char(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `correction_requests_article_id_foreign` (`article_id`),
  KEY `correction_requests_handled_by_foreign` (`handled_by`),
  KEY `correction_requests_status_created_at_index` (`status`,`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===== MODUL: 06_ADVERTISEMENT.sql - Periklanan =====

CREATE TABLE `advertisers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `company_name` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `contact_name` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci,
  `tax_id` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `website` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `advertisers_user_id_unique` (`user_id`),
  KEY `advertisers_status_index` (`status`),
  KEY `advertisers_email_index` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `advertisement_positions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `key` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `recommended_width` smallint unsigned DEFAULT NULL,
  `recommended_height` smallint unsigned DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `advertisement_positions_key_unique` (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `advertisements` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `advertiser_id` bigint unsigned DEFAULT NULL,
  `position_id` bigint unsigned NOT NULL,
  `type` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'image',
  `media_id` bigint unsigned DEFAULT NULL,
  `html_content` text COLLATE utf8mb4_unicode_ci,
  `target_url` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alt_text` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cta_label` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `starts_at` timestamp NULL DEFAULT NULL,
  `ends_at` timestamp NULL DEFAULT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `priority` smallint NOT NULL DEFAULT '0',
  `impressions_count` bigint unsigned NOT NULL DEFAULT '0',
  `clicks_count` bigint unsigned NOT NULL DEFAULT '0',
  `created_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `advertiser_profile_id` bigint unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `advertisements_uuid_unique` (`uuid`),
  KEY `advertisements_media_id_foreign` (`media_id`),
  KEY `advertisements_created_by_foreign` (`created_by`),
  KEY `advertisements_position_id_status_starts_at_ends_at_index` (`position_id`,`status`,`starts_at`,`ends_at`),
  KEY `advertisements_advertiser_id_index` (`advertiser_id`),
  KEY `advertisements_advertiser_profile_id_foreign` (`advertiser_profile_id`),
  CONSTRAINT `chk_ads_counters` CHECK (((`impressions_count` >= 0) and (`clicks_count` >= 0))),
  CONSTRAINT `chk_ads_status` CHECK ((`status` in (_utf8mb4'draft',_utf8mb4'scheduled',_utf8mb4'active',_utf8mb4'paused',_utf8mb4'expired',_utf8mb4'archived'))),
  CONSTRAINT `chk_ads_type` CHECK ((`type` in (_utf8mb4'image',_utf8mb4'html',_utf8mb4'advertorial'))),
  CONSTRAINT `chk_ads_window` CHECK (((`starts_at` is null) or (`ends_at` is null) or (`ends_at` > `starts_at`)))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `advertisement_inquiries` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `advertiser_id` bigint unsigned DEFAULT NULL,
  `placement_id` bigint unsigned DEFAULT NULL,
  `name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `company` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `budget` decimal(15,2) DEFAULT NULL,
  `desired_start_date` date DEFAULT NULL,
  `desired_end_date` date DEFAULT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'new',
  `handled_by` bigint unsigned DEFAULT NULL,
  `admin_notes` text COLLATE utf8mb4_unicode_ci,
  `resolved_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `advertisement_inquiries_advertiser_id_foreign` (`advertiser_id`),
  KEY `advertisement_inquiries_placement_id_foreign` (`placement_id`),
  KEY `advertisement_inquiries_handled_by_foreign` (`handled_by`),
  KEY `advertisement_inquiries_status_created_at_index` (`status`,`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `advertisement_clicks` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `advertisement_id` bigint unsigned NOT NULL,
  `clicked_at` timestamp NULL DEFAULT NULL,
  `ip_hash` char(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent_hash` char(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `referrer_host` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `article_id` bigint unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `advertisement_clicks_article_id_foreign` (`article_id`),
  KEY `advertisement_clicks_advertisement_id_clicked_at_index` (`advertisement_id`,`clicked_at`),
  KEY `advertisement_clicks_clicked_at_index` (`clicked_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `advertisement_daily_stats` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `advertisement_id` bigint unsigned NOT NULL,
  `date` date NOT NULL,
  `impressions` bigint unsigned NOT NULL DEFAULT '0',
  `unique_impressions` bigint unsigned NOT NULL DEFAULT '0',
  `clicks` bigint unsigned NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `advertisement_daily_stats_advertisement_id_date_unique` (`advertisement_id`,`date`),
  KEY `advertisement_daily_stats_date_index` (`date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `banners` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `media_id` bigint unsigned DEFAULT NULL,
  `link_url` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `position` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'home_top',
  `starts_at` timestamp NULL DEFAULT NULL,
  `ends_at` timestamp NULL DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `sort_order` smallint unsigned NOT NULL DEFAULT '0',
  `created_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `banners_media_id_foreign` (`media_id`),
  KEY `banners_created_by_foreign` (`created_by`),
  KEY `banners_position_is_active_sort_order_index` (`position`,`is_active`,`sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===== MODUL: 07_WEBSITE_CMS.sql - CMS Website =====

CREATE TABLE `pages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `excerpt` text COLLATE utf8mb4_unicode_ci,
  `body` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `template` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'default',
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `published_at` timestamp NULL DEFAULT NULL,
  `author_id` bigint unsigned DEFAULT NULL,
  `og_image_id` bigint unsigned DEFAULT NULL,
  `meta_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_description` varchar(320) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pages_slug_unique` (`slug`),
  KEY `pages_author_id_foreign` (`author_id`),
  KEY `pages_og_image_id_foreign` (`og_image_id`),
  KEY `pages_status_published_at_index` (`status`,`published_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `menus` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `location` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `menus_location_unique` (`location`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `menu_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `menu_id` bigint unsigned NOT NULL,
  `parent_id` bigint unsigned DEFAULT NULL,
  `label` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'url',
  `target_id` bigint unsigned DEFAULT NULL,
  `url` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `target_blank` tinyint(1) NOT NULL DEFAULT '0',
  `sort_order` smallint unsigned NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `menu_items_parent_id_foreign` (`parent_id`),
  KEY `menu_items_menu_id_parent_id_sort_order_index` (`menu_id`,`parent_id`,`sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `redirects` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `from_path` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `to_path` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status_code` smallint unsigned NOT NULL DEFAULT '301',
  `hits` bigint unsigned NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `redirects_from_path_unique` (`from_path`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `group_name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'general',
  `key` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` longtext COLLATE utf8mb4_unicode_ci,
  `type` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'string',
  `is_public` tinyint(1) NOT NULL DEFAULT '0',
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `settings_key_unique` (`key`),
  KEY `settings_updated_by_foreign` (`updated_by`),
  KEY `settings_group_name_index` (`group_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===== MODUL: 08_SYSTEM_INFRASTRUCTURE.sql - Infrastruktur Sistem =====

CREATE TABLE `activity_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `log_name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'default',
  `description` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subject_type` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subject_id` bigint unsigned DEFAULT NULL,
  `causer_type` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `causer_id` bigint unsigned DEFAULT NULL,
  `properties` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `ip_hash` char(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `request_id` char(36) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `activity_logs_subject_type_subject_id_index` (`subject_type`,`subject_id`),
  KEY `activity_logs_causer_type_causer_id_index` (`causer_type`,`causer_id`),
  KEY `activity_logs_log_name_created_at_index` (`log_name`,`created_at`),
  KEY `activity_logs_created_at_index` (`created_at`),
  CONSTRAINT `activity_logs_chk_1` CHECK (json_valid(`properties`))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `notifications` (
  `id` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_id` bigint unsigned NOT NULL,
  `data` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`,`notifiable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `system_notifications` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `body` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `level` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'info',
  `audience` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'all',
  `starts_at` timestamp NULL DEFAULT NULL,
  `ends_at` timestamp NULL DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `system_notifications_created_by_foreign` (`created_by`),
  KEY `system_notifications_is_active_starts_at_ends_at_index` (`is_active`,`starts_at`,`ends_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `newsletter_subscribers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `email` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `confirmation_token` char(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `confirmed_at` timestamp NULL DEFAULT NULL,
  `unsubscribed_at` timestamp NULL DEFAULT NULL,
  `source` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ip_hash` char(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `newsletter_subscribers_email_unique` (`email`),
  KEY `newsletter_subscribers_status_index` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===== FOREIGN KEY =====

-- Foreign key constraints lintas modul.
-- Jalankan file ini SETELAH semua file tabel (01-08) selesai diimpor.
-- Nama constraint, kolom, parent, ON DELETE, dan ON UPDATE sesuai database sumber.

-- advertisement_clicks.advertisement_clicks_advertisement_id_foreign -> advertisements
ALTER TABLE `advertisement_clicks`
  ADD CONSTRAINT `advertisement_clicks_advertisement_id_foreign` FOREIGN KEY (`advertisement_id`) REFERENCES `advertisements` (`id`)
  ON DELETE CASCADE ON UPDATE NO ACTION;

-- advertisement_clicks.advertisement_clicks_article_id_foreign -> articles
ALTER TABLE `advertisement_clicks`
  ADD CONSTRAINT `advertisement_clicks_article_id_foreign` FOREIGN KEY (`article_id`) REFERENCES `articles` (`id`)
  ON DELETE SET NULL ON UPDATE NO ACTION;

-- advertisement_daily_stats.advertisement_daily_stats_advertisement_id_foreign -> advertisements
ALTER TABLE `advertisement_daily_stats`
  ADD CONSTRAINT `advertisement_daily_stats_advertisement_id_foreign` FOREIGN KEY (`advertisement_id`) REFERENCES `advertisements` (`id`)
  ON DELETE CASCADE ON UPDATE NO ACTION;

-- advertisement_inquiries.advertisement_inquiries_advertiser_id_foreign -> advertisers
ALTER TABLE `advertisement_inquiries`
  ADD CONSTRAINT `advertisement_inquiries_advertiser_id_foreign` FOREIGN KEY (`advertiser_id`) REFERENCES `advertisers` (`id`)
  ON DELETE SET NULL ON UPDATE NO ACTION;

-- advertisement_inquiries.advertisement_inquiries_handled_by_foreign -> users
ALTER TABLE `advertisement_inquiries`
  ADD CONSTRAINT `advertisement_inquiries_handled_by_foreign` FOREIGN KEY (`handled_by`) REFERENCES `users` (`id`)
  ON DELETE SET NULL ON UPDATE NO ACTION;

-- advertisement_inquiries.advertisement_inquiries_placement_id_foreign -> advertisement_positions
ALTER TABLE `advertisement_inquiries`
  ADD CONSTRAINT `advertisement_inquiries_placement_id_foreign` FOREIGN KEY (`placement_id`) REFERENCES `advertisement_positions` (`id`)
  ON DELETE SET NULL ON UPDATE NO ACTION;

-- advertisements.advertisements_advertiser_id_foreign -> users
ALTER TABLE `advertisements`
  ADD CONSTRAINT `advertisements_advertiser_id_foreign` FOREIGN KEY (`advertiser_id`) REFERENCES `users` (`id`)
  ON DELETE SET NULL ON UPDATE NO ACTION;

-- advertisements.advertisements_advertiser_profile_id_foreign -> advertisers
ALTER TABLE `advertisements`
  ADD CONSTRAINT `advertisements_advertiser_profile_id_foreign` FOREIGN KEY (`advertiser_profile_id`) REFERENCES `advertisers` (`id`)
  ON DELETE SET NULL ON UPDATE NO ACTION;

-- advertisements.advertisements_created_by_foreign -> users
ALTER TABLE `advertisements`
  ADD CONSTRAINT `advertisements_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`)
  ON DELETE SET NULL ON UPDATE NO ACTION;

-- advertisements.advertisements_media_id_foreign -> media
ALTER TABLE `advertisements`
  ADD CONSTRAINT `advertisements_media_id_foreign` FOREIGN KEY (`media_id`) REFERENCES `media` (`id`)
  ON DELETE SET NULL ON UPDATE NO ACTION;

-- advertisements.advertisements_position_id_foreign -> advertisement_positions
ALTER TABLE `advertisements`
  ADD CONSTRAINT `advertisements_position_id_foreign` FOREIGN KEY (`position_id`) REFERENCES `advertisement_positions` (`id`)
  ON DELETE NO ACTION ON UPDATE NO ACTION;

-- advertisers.advertisers_user_id_foreign -> users
ALTER TABLE `advertisers`
  ADD CONSTRAINT `advertisers_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
  ON DELETE SET NULL ON UPDATE NO ACTION;

-- article_approvals.article_approvals_approver_id_foreign -> users
ALTER TABLE `article_approvals`
  ADD CONSTRAINT `article_approvals_approver_id_foreign` FOREIGN KEY (`approver_id`) REFERENCES `users` (`id`)
  ON DELETE SET NULL ON UPDATE NO ACTION;

-- article_approvals.article_approvals_article_id_foreign -> articles
ALTER TABLE `article_approvals`
  ADD CONSTRAINT `article_approvals_article_id_foreign` FOREIGN KEY (`article_id`) REFERENCES `articles` (`id`)
  ON DELETE CASCADE ON UPDATE NO ACTION;

-- article_approvals.article_approvals_submission_id_foreign -> article_submissions
ALTER TABLE `article_approvals`
  ADD CONSTRAINT `article_approvals_submission_id_foreign` FOREIGN KEY (`submission_id`) REFERENCES `article_submissions` (`id`)
  ON DELETE SET NULL ON UPDATE NO ACTION;

-- article_assignments.article_assignments_article_id_foreign -> articles
ALTER TABLE `article_assignments`
  ADD CONSTRAINT `article_assignments_article_id_foreign` FOREIGN KEY (`article_id`) REFERENCES `articles` (`id`)
  ON DELETE CASCADE ON UPDATE NO ACTION;

-- article_assignments.article_assignments_assigned_by_foreign -> users
ALTER TABLE `article_assignments`
  ADD CONSTRAINT `article_assignments_assigned_by_foreign` FOREIGN KEY (`assigned_by`) REFERENCES `users` (`id`)
  ON DELETE SET NULL ON UPDATE NO ACTION;

-- article_assignments.article_assignments_editor_id_foreign -> users
ALTER TABLE `article_assignments`
  ADD CONSTRAINT `article_assignments_editor_id_foreign` FOREIGN KEY (`editor_id`) REFERENCES `users` (`id`)
  ON DELETE CASCADE ON UPDATE NO ACTION;

-- article_authors.article_authors_article_id_foreign -> articles
ALTER TABLE `article_authors`
  ADD CONSTRAINT `article_authors_article_id_foreign` FOREIGN KEY (`article_id`) REFERENCES `articles` (`id`)
  ON DELETE CASCADE ON UPDATE NO ACTION;

-- article_authors.article_authors_user_id_foreign -> users
ALTER TABLE `article_authors`
  ADD CONSTRAINT `article_authors_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
  ON DELETE CASCADE ON UPDATE NO ACTION;

-- article_category.article_category_article_id_foreign -> articles
ALTER TABLE `article_category`
  ADD CONSTRAINT `article_category_article_id_foreign` FOREIGN KEY (`article_id`) REFERENCES `articles` (`id`)
  ON DELETE CASCADE ON UPDATE NO ACTION;

-- article_category.article_category_category_id_foreign -> categories
ALTER TABLE `article_category`
  ADD CONSTRAINT `article_category_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`)
  ON DELETE CASCADE ON UPDATE NO ACTION;

-- article_daily_stats.article_daily_stats_article_id_foreign -> articles
ALTER TABLE `article_daily_stats`
  ADD CONSTRAINT `article_daily_stats_article_id_foreign` FOREIGN KEY (`article_id`) REFERENCES `articles` (`id`)
  ON DELETE CASCADE ON UPDATE NO ACTION;

-- article_media.article_media_article_id_foreign -> articles
ALTER TABLE `article_media`
  ADD CONSTRAINT `article_media_article_id_foreign` FOREIGN KEY (`article_id`) REFERENCES `articles` (`id`)
  ON DELETE CASCADE ON UPDATE NO ACTION;

-- article_media.article_media_media_id_foreign -> media
ALTER TABLE `article_media`
  ADD CONSTRAINT `article_media_media_id_foreign` FOREIGN KEY (`media_id`) REFERENCES `media` (`id`)
  ON DELETE CASCADE ON UPDATE NO ACTION;

-- article_related.article_related_article_id_foreign -> articles
ALTER TABLE `article_related`
  ADD CONSTRAINT `article_related_article_id_foreign` FOREIGN KEY (`article_id`) REFERENCES `articles` (`id`)
  ON DELETE CASCADE ON UPDATE NO ACTION;

-- article_related.article_related_related_article_id_foreign -> articles
ALTER TABLE `article_related`
  ADD CONSTRAINT `article_related_related_article_id_foreign` FOREIGN KEY (`related_article_id`) REFERENCES `articles` (`id`)
  ON DELETE CASCADE ON UPDATE NO ACTION;

-- article_reports.article_reports_article_id_foreign -> articles
ALTER TABLE `article_reports`
  ADD CONSTRAINT `article_reports_article_id_foreign` FOREIGN KEY (`article_id`) REFERENCES `articles` (`id`)
  ON DELETE CASCADE ON UPDATE NO ACTION;

-- article_reports.article_reports_handled_by_foreign -> users
ALTER TABLE `article_reports`
  ADD CONSTRAINT `article_reports_handled_by_foreign` FOREIGN KEY (`handled_by`) REFERENCES `users` (`id`)
  ON DELETE SET NULL ON UPDATE NO ACTION;

-- article_reports.article_reports_reporter_id_foreign -> users
ALTER TABLE `article_reports`
  ADD CONSTRAINT `article_reports_reporter_id_foreign` FOREIGN KEY (`reporter_id`) REFERENCES `users` (`id`)
  ON DELETE SET NULL ON UPDATE NO ACTION;

-- article_reviews.article_reviews_article_id_foreign -> articles
ALTER TABLE `article_reviews`
  ADD CONSTRAINT `article_reviews_article_id_foreign` FOREIGN KEY (`article_id`) REFERENCES `articles` (`id`)
  ON DELETE CASCADE ON UPDATE NO ACTION;

-- article_reviews.article_reviews_reviewer_id_foreign -> users
ALTER TABLE `article_reviews`
  ADD CONSTRAINT `article_reviews_reviewer_id_foreign` FOREIGN KEY (`reviewer_id`) REFERENCES `users` (`id`)
  ON DELETE SET NULL ON UPDATE NO ACTION;

-- article_reviews.article_reviews_submission_id_foreign -> article_submissions
ALTER TABLE `article_reviews`
  ADD CONSTRAINT `article_reviews_submission_id_foreign` FOREIGN KEY (`submission_id`) REFERENCES `article_submissions` (`id`)
  ON DELETE SET NULL ON UPDATE NO ACTION;

-- article_revisions.article_revisions_article_id_foreign -> articles
ALTER TABLE `article_revisions`
  ADD CONSTRAINT `article_revisions_article_id_foreign` FOREIGN KEY (`article_id`) REFERENCES `articles` (`id`)
  ON DELETE CASCADE ON UPDATE NO ACTION;

-- article_revisions.article_revisions_category_id_foreign -> categories
ALTER TABLE `article_revisions`
  ADD CONSTRAINT `article_revisions_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`)
  ON DELETE SET NULL ON UPDATE NO ACTION;

-- article_revisions.article_revisions_changed_by_foreign -> users
ALTER TABLE `article_revisions`
  ADD CONSTRAINT `article_revisions_changed_by_foreign` FOREIGN KEY (`changed_by`) REFERENCES `users` (`id`)
  ON DELETE SET NULL ON UPDATE NO ACTION;

-- article_sources.article_sources_article_id_foreign -> articles
ALTER TABLE `article_sources`
  ADD CONSTRAINT `article_sources_article_id_foreign` FOREIGN KEY (`article_id`) REFERENCES `articles` (`id`)
  ON DELETE CASCADE ON UPDATE NO ACTION;

-- article_status_history.article_status_history_article_id_foreign -> articles
ALTER TABLE `article_status_history`
  ADD CONSTRAINT `article_status_history_article_id_foreign` FOREIGN KEY (`article_id`) REFERENCES `articles` (`id`)
  ON DELETE CASCADE ON UPDATE NO ACTION;

-- article_status_history.article_status_history_changed_by_foreign -> users
ALTER TABLE `article_status_history`
  ADD CONSTRAINT `article_status_history_changed_by_foreign` FOREIGN KEY (`changed_by`) REFERENCES `users` (`id`)
  ON DELETE SET NULL ON UPDATE NO ACTION;

-- article_submissions.article_submissions_article_id_foreign -> articles
ALTER TABLE `article_submissions`
  ADD CONSTRAINT `article_submissions_article_id_foreign` FOREIGN KEY (`article_id`) REFERENCES `articles` (`id`)
  ON DELETE CASCADE ON UPDATE NO ACTION;

-- article_submissions.article_submissions_assigned_editor_id_foreign -> users
ALTER TABLE `article_submissions`
  ADD CONSTRAINT `article_submissions_assigned_editor_id_foreign` FOREIGN KEY (`assigned_editor_id`) REFERENCES `users` (`id`)
  ON DELETE SET NULL ON UPDATE NO ACTION;

-- article_submissions.article_submissions_submitted_by_foreign -> users
ALTER TABLE `article_submissions`
  ADD CONSTRAINT `article_submissions_submitted_by_foreign` FOREIGN KEY (`submitted_by`) REFERENCES `users` (`id`)
  ON DELETE SET NULL ON UPDATE NO ACTION;

-- article_tag.article_tag_article_id_foreign -> articles
ALTER TABLE `article_tag`
  ADD CONSTRAINT `article_tag_article_id_foreign` FOREIGN KEY (`article_id`) REFERENCES `articles` (`id`)
  ON DELETE CASCADE ON UPDATE NO ACTION;

-- article_tag.article_tag_tag_id_foreign -> tags
ALTER TABLE `article_tag`
  ADD CONSTRAINT `article_tag_tag_id_foreign` FOREIGN KEY (`tag_id`) REFERENCES `tags` (`id`)
  ON DELETE CASCADE ON UPDATE NO ACTION;

-- article_views.article_views_article_id_foreign -> articles
ALTER TABLE `article_views`
  ADD CONSTRAINT `article_views_article_id_foreign` FOREIGN KEY (`article_id`) REFERENCES `articles` (`id`)
  ON DELETE CASCADE ON UPDATE NO ACTION;

-- articles.articles_approved_by_foreign -> users
ALTER TABLE `articles`
  ADD CONSTRAINT `articles_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`)
  ON DELETE SET NULL ON UPDATE NO ACTION;

-- articles.articles_assigned_editor_id_foreign -> users
ALTER TABLE `articles`
  ADD CONSTRAINT `articles_assigned_editor_id_foreign` FOREIGN KEY (`assigned_editor_id`) REFERENCES `users` (`id`)
  ON DELETE SET NULL ON UPDATE NO ACTION;

-- articles.articles_author_id_foreign -> users
ALTER TABLE `articles`
  ADD CONSTRAINT `articles_author_id_foreign` FOREIGN KEY (`author_id`) REFERENCES `users` (`id`)
  ON DELETE NO ACTION ON UPDATE NO ACTION;

-- articles.articles_category_id_foreign -> categories
ALTER TABLE `articles`
  ADD CONSTRAINT `articles_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`)
  ON DELETE NO ACTION ON UPDATE NO ACTION;

-- articles.articles_created_by_foreign -> users
ALTER TABLE `articles`
  ADD CONSTRAINT `articles_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`)
  ON DELETE SET NULL ON UPDATE NO ACTION;

-- articles.articles_featured_image_id_foreign -> media
ALTER TABLE `articles`
  ADD CONSTRAINT `articles_featured_image_id_foreign` FOREIGN KEY (`featured_image_id`) REFERENCES `media` (`id`)
  ON DELETE SET NULL ON UPDATE NO ACTION;

-- articles.articles_og_image_id_foreign -> media
ALTER TABLE `articles`
  ADD CONSTRAINT `articles_og_image_id_foreign` FOREIGN KEY (`og_image_id`) REFERENCES `media` (`id`)
  ON DELETE SET NULL ON UPDATE NO ACTION;

-- articles.articles_updated_by_foreign -> users
ALTER TABLE `articles`
  ADD CONSTRAINT `articles_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`)
  ON DELETE SET NULL ON UPDATE NO ACTION;

-- banners.banners_created_by_foreign -> users
ALTER TABLE `banners`
  ADD CONSTRAINT `banners_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`)
  ON DELETE SET NULL ON UPDATE NO ACTION;

-- banners.banners_media_id_foreign -> media
ALTER TABLE `banners`
  ADD CONSTRAINT `banners_media_id_foreign` FOREIGN KEY (`media_id`) REFERENCES `media` (`id`)
  ON DELETE SET NULL ON UPDATE NO ACTION;

-- categories.categories_parent_id_foreign -> categories
ALTER TABLE `categories`
  ADD CONSTRAINT `categories_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `categories` (`id`)
  ON DELETE SET NULL ON UPDATE NO ACTION;

-- comment_reports.comment_reports_comment_id_foreign -> comments
ALTER TABLE `comment_reports`
  ADD CONSTRAINT `comment_reports_comment_id_foreign` FOREIGN KEY (`comment_id`) REFERENCES `comments` (`id`)
  ON DELETE CASCADE ON UPDATE NO ACTION;

-- comment_reports.comment_reports_handled_by_foreign -> users
ALTER TABLE `comment_reports`
  ADD CONSTRAINT `comment_reports_handled_by_foreign` FOREIGN KEY (`handled_by`) REFERENCES `users` (`id`)
  ON DELETE SET NULL ON UPDATE NO ACTION;

-- comment_reports.comment_reports_reporter_id_foreign -> users
ALTER TABLE `comment_reports`
  ADD CONSTRAINT `comment_reports_reporter_id_foreign` FOREIGN KEY (`reporter_id`) REFERENCES `users` (`id`)
  ON DELETE SET NULL ON UPDATE NO ACTION;

-- comments.comments_approved_by_foreign -> users
ALTER TABLE `comments`
  ADD CONSTRAINT `comments_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`)
  ON DELETE SET NULL ON UPDATE NO ACTION;

-- comments.comments_article_id_foreign -> articles
ALTER TABLE `comments`
  ADD CONSTRAINT `comments_article_id_foreign` FOREIGN KEY (`article_id`) REFERENCES `articles` (`id`)
  ON DELETE CASCADE ON UPDATE NO ACTION;

-- comments.comments_parent_id_foreign -> comments
ALTER TABLE `comments`
  ADD CONSTRAINT `comments_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `comments` (`id`)
  ON DELETE CASCADE ON UPDATE NO ACTION;

-- comments.comments_user_id_foreign -> users
ALTER TABLE `comments`
  ADD CONSTRAINT `comments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
  ON DELETE SET NULL ON UPDATE NO ACTION;

-- contact_messages.contact_messages_article_id_foreign -> articles
ALTER TABLE `contact_messages`
  ADD CONSTRAINT `contact_messages_article_id_foreign` FOREIGN KEY (`article_id`) REFERENCES `articles` (`id`)
  ON DELETE SET NULL ON UPDATE NO ACTION;

-- contact_messages.contact_messages_handled_by_foreign -> users
ALTER TABLE `contact_messages`
  ADD CONSTRAINT `contact_messages_handled_by_foreign` FOREIGN KEY (`handled_by`) REFERENCES `users` (`id`)
  ON DELETE SET NULL ON UPDATE NO ACTION;

-- correction_requests.correction_requests_article_id_foreign -> articles
ALTER TABLE `correction_requests`
  ADD CONSTRAINT `correction_requests_article_id_foreign` FOREIGN KEY (`article_id`) REFERENCES `articles` (`id`)
  ON DELETE CASCADE ON UPDATE NO ACTION;

-- correction_requests.correction_requests_handled_by_foreign -> users
ALTER TABLE `correction_requests`
  ADD CONSTRAINT `correction_requests_handled_by_foreign` FOREIGN KEY (`handled_by`) REFERENCES `users` (`id`)
  ON DELETE SET NULL ON UPDATE NO ACTION;

-- email_verifications.email_verifications_user_id_foreign -> users
ALTER TABLE `email_verifications`
  ADD CONSTRAINT `email_verifications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
  ON DELETE CASCADE ON UPDATE NO ACTION;

-- login_attempts.login_attempts_user_id_foreign -> users
ALTER TABLE `login_attempts`
  ADD CONSTRAINT `login_attempts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
  ON DELETE SET NULL ON UPDATE NO ACTION;

-- media.media_folder_id_foreign -> media_folders
ALTER TABLE `media`
  ADD CONSTRAINT `media_folder_id_foreign` FOREIGN KEY (`folder_id`) REFERENCES `media_folders` (`id`)
  ON DELETE SET NULL ON UPDATE NO ACTION;

-- media.media_uploaded_by_foreign -> users
ALTER TABLE `media`
  ADD CONSTRAINT `media_uploaded_by_foreign` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`)
  ON DELETE SET NULL ON UPDATE NO ACTION;

-- media_folders.media_folders_created_by_foreign -> users
ALTER TABLE `media_folders`
  ADD CONSTRAINT `media_folders_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`)
  ON DELETE SET NULL ON UPDATE NO ACTION;

-- media_folders.media_folders_parent_id_foreign -> media_folders
ALTER TABLE `media_folders`
  ADD CONSTRAINT `media_folders_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `media_folders` (`id`)
  ON DELETE SET NULL ON UPDATE NO ACTION;

-- menu_items.menu_items_menu_id_foreign -> menus
ALTER TABLE `menu_items`
  ADD CONSTRAINT `menu_items_menu_id_foreign` FOREIGN KEY (`menu_id`) REFERENCES `menus` (`id`)
  ON DELETE CASCADE ON UPDATE NO ACTION;

-- menu_items.menu_items_parent_id_foreign -> menu_items
ALTER TABLE `menu_items`
  ADD CONSTRAINT `menu_items_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `menu_items` (`id`)
  ON DELETE SET NULL ON UPDATE NO ACTION;

-- model_has_permissions.model_has_permissions_permission_id_foreign -> permissions
ALTER TABLE `model_has_permissions`
  ADD CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`)
  ON DELETE CASCADE ON UPDATE NO ACTION;

-- model_has_roles.model_has_roles_role_id_foreign -> roles
ALTER TABLE `model_has_roles`
  ADD CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`)
  ON DELETE CASCADE ON UPDATE NO ACTION;

-- pages.pages_author_id_foreign -> users
ALTER TABLE `pages`
  ADD CONSTRAINT `pages_author_id_foreign` FOREIGN KEY (`author_id`) REFERENCES `users` (`id`)
  ON DELETE SET NULL ON UPDATE NO ACTION;

-- pages.pages_og_image_id_foreign -> media
ALTER TABLE `pages`
  ADD CONSTRAINT `pages_og_image_id_foreign` FOREIGN KEY (`og_image_id`) REFERENCES `media` (`id`)
  ON DELETE SET NULL ON UPDATE NO ACTION;

-- role_has_permissions.role_has_permissions_permission_id_foreign -> permissions
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`)
  ON DELETE CASCADE ON UPDATE NO ACTION;

-- role_has_permissions.role_has_permissions_role_id_foreign -> roles
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`)
  ON DELETE CASCADE ON UPDATE NO ACTION;

-- settings.settings_updated_by_foreign -> users
ALTER TABLE `settings`
  ADD CONSTRAINT `settings_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`)
  ON DELETE SET NULL ON UPDATE NO ACTION;

-- system_notifications.system_notifications_created_by_foreign -> users
ALTER TABLE `system_notifications`
  ADD CONSTRAINT `system_notifications_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`)
  ON DELETE SET NULL ON UPDATE NO ACTION;

-- user_profiles.user_profiles_user_id_foreign -> users
ALTER TABLE `user_profiles`
  ADD CONSTRAINT `user_profiles_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
  ON DELETE CASCADE ON UPDATE NO ACTION;

-- user_profiles.user_profiles_verified_by_foreign -> users
ALTER TABLE `user_profiles`
  ADD CONSTRAINT `user_profiles_verified_by_foreign` FOREIGN KEY (`verified_by`) REFERENCES `users` (`id`)
  ON DELETE SET NULL ON UPDATE NO ACTION;

-- users.users_avatar_media_id_foreign -> media
ALTER TABLE `users`
  ADD CONSTRAINT `users_avatar_media_id_foreign` FOREIGN KEY (`avatar_media_id`) REFERENCES `media` (`id`)
  ON DELETE SET NULL ON UPDATE NO ACTION;

SET SQL_MODE=@OLD_SQL_MODE;
SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS;
