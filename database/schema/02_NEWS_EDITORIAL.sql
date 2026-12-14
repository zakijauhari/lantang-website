-- ============================================================================
-- LANTANG.COM - Database Schema Split
-- File   : 02_NEWS_EDITORIAL.sql
-- Modul  : Editorial Berita & Artikel
-- Isi    : 14 tabel (struktur saja, tanpa data)
-- Sumber : lantang_db @ 127.0.0.1:3309 (MySQL Community Server 9.7.4)
-- Dibuat : 2026-11-16
-- Catatan: Foreign key TIDAK disertakan di file ini; lihat 09_FOREIGN_KEY_RELATIONSHIPS.sql
-- ============================================================================

SET NAMES utf8mb4;
SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0;
SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO';
-- ---------------------------------------------------------------------------
-- Tabel: articles
-- ---------------------------------------------------------------------------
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

-- ---------------------------------------------------------------------------
-- Tabel: article_authors
-- ---------------------------------------------------------------------------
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

-- ---------------------------------------------------------------------------
-- Tabel: article_submissions
-- ---------------------------------------------------------------------------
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

-- ---------------------------------------------------------------------------
-- Tabel: article_assignments
-- ---------------------------------------------------------------------------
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

-- ---------------------------------------------------------------------------
-- Tabel: article_approvals
-- ---------------------------------------------------------------------------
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

-- ---------------------------------------------------------------------------
-- Tabel: article_reviews
-- ---------------------------------------------------------------------------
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

-- ---------------------------------------------------------------------------
-- Tabel: article_revisions
-- ---------------------------------------------------------------------------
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

-- ---------------------------------------------------------------------------
-- Tabel: article_status_history
-- ---------------------------------------------------------------------------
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

-- ---------------------------------------------------------------------------
-- Tabel: article_sources
-- ---------------------------------------------------------------------------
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

-- ---------------------------------------------------------------------------
-- Tabel: article_media
-- ---------------------------------------------------------------------------
CREATE TABLE `article_media` (
  `article_id` bigint unsigned NOT NULL,
  `media_id` bigint unsigned NOT NULL,
  `role` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'gallery',
  `sort_order` smallint unsigned NOT NULL DEFAULT '0',
  `caption` text COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`article_id`,`media_id`,`role`),
  KEY `article_media_media_id_index` (`media_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------------
-- Tabel: article_related
-- ---------------------------------------------------------------------------
CREATE TABLE `article_related` (
  `article_id` bigint unsigned NOT NULL,
  `related_article_id` bigint unsigned NOT NULL,
  `sort_order` smallint unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`article_id`,`related_article_id`),
  KEY `article_related_related_article_id_index` (`related_article_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------------
-- Tabel: article_views
-- ---------------------------------------------------------------------------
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

-- ---------------------------------------------------------------------------
-- Tabel: article_daily_stats
-- ---------------------------------------------------------------------------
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

-- ---------------------------------------------------------------------------
-- Tabel: article_reports
-- ---------------------------------------------------------------------------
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

SET SQL_MODE=@OLD_SQL_MODE;
SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS;
