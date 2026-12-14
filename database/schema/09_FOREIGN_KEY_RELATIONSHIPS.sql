-- ============================================================================
-- LANTANG.COM - Database Schema Split
-- File   : 09_FOREIGN_KEY_RELATIONSHIPS.sql
-- Modul  : Relasi Foreign Key Lintas Modul
-- Isi    : 86 foreign key (struktur relasi, tanpa data)
-- Sumber : lantang_db @ 127.0.0.1:3309 (MySQL Community Server 9.7.4)
-- Dibuat : 2026-11-16
-- Catatan: File ini hanya berisi ALTER TABLE ADD CONSTRAINT; jalankan setelah 01-08.
-- ============================================================================

SET NAMES utf8mb4;
SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0;
SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO';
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