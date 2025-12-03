/*
 Navicat MySQL Dump SQL

 Source Server         : Localhost
 Source Server Type    : MySQL
 Source Server Version : 80403 (8.4.3)
 Source Host           : localhost:3306
 Source Schema         : clinical_management

 Target Server Type    : MySQL
 Target Server Version : 80403 (8.4.3)
 File Encoding         : 65001

 Date: 27/11/2025 18:32:37
*/

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------
-- Table structure for actions_history
-- ----------------------------
DROP TABLE IF EXISTS `actions_history`;
CREATE TABLE `actions_history`  (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL DEFAULT NULL,
  `content_id` int UNSIGNED NULL DEFAULT NULL,
  `content_type` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL DEFAULT NULL,
  `content_category` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL DEFAULT NULL,
  `lead_id` int UNSIGNED NULL DEFAULT NULL,
  `time_id` int UNSIGNED NULL DEFAULT NULL,
  `customer_id` int UNSIGNED NULL DEFAULT NULL,
  `customer_name` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL DEFAULT NULL,
  `comments` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL DEFAULT NULL,
  `status` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL DEFAULT NULL,
  `channel_type` varchar(15) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `content_id`(`content_id` ASC) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 114691 CHARACTER SET = utf8mb3 COLLATE = utf8mb3_general_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of actions_history
-- ----------------------------

-- ----------------------------
-- Table structure for activity_logs
-- ----------------------------
DROP TABLE IF EXISTS `activity_logs`;
CREATE TABLE `activity_logs`  (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `content_type` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `content_id` int NOT NULL,
  `action` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `detail` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
  `data` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 127 CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = COMPACT;

-- ----------------------------
-- Records of activity_logs
-- ----------------------------

-- ----------------------------
-- Table structure for agent_events
-- ----------------------------
DROP TABLE IF EXISTS `agent_events`;
CREATE TABLE `agent_events`  (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `time_id` int UNSIGNED NOT NULL DEFAULT 0,
  `lead_id` bigint UNSIGNED NULL DEFAULT NULL,
  `pending_lead_id` bigint NULL DEFAULT NULL,
  `lead_time_id` int UNSIGNED NULL DEFAULT NULL,
  `pending_lead_time_id` int NULL DEFAULT NULL,
  `queue` varchar(30) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `agent` int NULL DEFAULT NULL,
  `event` varchar(30) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `start_time` int NULL DEFAULT 0,
  `end_time` int NULL DEFAULT 0,
  `team_id` int NULL DEFAULT NULL,
  `group_id` int NULL DEFAULT NULL,
  `distro_id` int NOT NULL,
  `email_id` int NULL DEFAULT NULL,
  `time_spent` int UNSIGNED NULL DEFAULT 0,
  `agent_ip` varchar(20) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL DEFAULT '',
  `server_ip` varchar(20) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL DEFAULT '',
  `is_transferred` tinyint NULL DEFAULT 0,
  `last_event_duration` int NULL DEFAULT NULL,
  `disposition` varchar(30) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `first_response_sla_setting` int UNSIGNED NULL DEFAULT NULL COMMENT 'settings for sla in unixtime',
  `first_response_time_id` int NOT NULL COMMENT 'time when agent send first reply',
  `resolution_sla_setting` int NULL DEFAULT NULL COMMENT 'resoultion sla setting in unixtime',
  `resolution_sla_time_id` int NULL DEFAULT NULL COMMENT 'time when pending lead disposed',
  `unassigned_reason` varchar(128) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `unassign_by` varchar(128) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `idx_queue`(`queue` ASC) USING BTREE,
  INDEX `idx_agent`(`agent` ASC) USING BTREE,
  INDEX `idx_event`(`event` ASC) USING BTREE,
  INDEX `idx_time_id`(`time_id` ASC) USING BTREE,
  INDEX `idx_team_id`(`team_id` ASC) USING BTREE,
  INDEX `idx_email_id`(`email_id` ASC) USING BTREE,
  INDEX `idx_group_id`(`group_id` ASC) USING BTREE,
  INDEX `idx_lead_time_id`(`lead_time_id` ASC) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 7 CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of agent_events
-- ----------------------------

-- ----------------------------
-- Table structure for call_categories
-- ----------------------------
DROP TABLE IF EXISTS `call_categories`;
CREATE TABLE `call_categories`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `type` varchar(20) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `category_type` varchar(20) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `active` enum('Y','N') CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT 'Y',
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 129 CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = COMPACT;

-- ----------------------------
-- Records of call_categories
-- ----------------------------

-- ----------------------------
-- Table structure for campus
-- ----------------------------
DROP TABLE IF EXISTS `campus`;
CREATE TABLE `campus`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `region_id` int NULL DEFAULT NULL,
  `name` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `branch_code` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `is_active` enum('N','Y') CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT 'Y',
  `ticket_flow` enum('internal','external') CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT 'external',
  `address` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `contact_number` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 555 CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of campus
-- ----------------------------

-- ----------------------------
-- Table structure for canned_response_assignments
-- ----------------------------
DROP TABLE IF EXISTS `canned_response_assignments`;
CREATE TABLE `canned_response_assignments`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `canned_response_id` int NULL DEFAULT NULL,
  `client_id` int NOT NULL,
  `client_campaign_id` int NOT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 2 CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = COMPACT;

-- ----------------------------
-- Records of canned_response_assignments
-- ----------------------------

-- ----------------------------
-- Table structure for canned_response_detail_views
-- ----------------------------
DROP TABLE IF EXISTS `canned_response_detail_views`;
CREATE TABLE `canned_response_detail_views`  (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `time_id` int UNSIGNED NULL DEFAULT NULL,
  `content_id` int UNSIGNED NULL DEFAULT NULL,
  `user_id` int UNSIGNED NULL DEFAULT NULL,
  `source` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `ip` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = COMPACT;

-- ----------------------------
-- Records of canned_response_detail_views
-- ----------------------------

-- ----------------------------
-- Table structure for canned_response_details
-- ----------------------------
DROP TABLE IF EXISTS `canned_response_details`;
CREATE TABLE `canned_response_details`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `canned_response_id` int NULL DEFAULT NULL,
  `client_id` int NULL DEFAULT NULL,
  `question` tinytext CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL,
  `answer` longtext CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL,
  `is_active` enum('Y','N') CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `created_at` int NULL DEFAULT NULL,
  `created_by` int NULL DEFAULT NULL,
  `updated_at` int NULL DEFAULT NULL,
  `updated_by` int NULL DEFAULT NULL,
  `total_views` int NULL DEFAULT 0,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 2 CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = COMPACT;

-- ----------------------------
-- Records of canned_response_details
-- ----------------------------

-- ----------------------------
-- Table structure for canned_responses
-- ----------------------------
DROP TABLE IF EXISTS `canned_responses`;
CREATE TABLE `canned_responses`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `client_id` int NULL DEFAULT NULL,
  `description` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL,
  `is_active` enum('Y','N') CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT 'Y',
  `created_at` int NULL DEFAULT NULL,
  `created_by` int NULL DEFAULT NULL,
  `updated_at` int NULL DEFAULT NULL,
  `updated_by` int NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 2 CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = COMPACT;

-- ----------------------------
-- Records of canned_responses
-- ----------------------------

-- ----------------------------
-- Table structure for ccm_attachment_downloads
-- ----------------------------
DROP TABLE IF EXISTS `ccm_attachment_downloads`;
CREATE TABLE `ccm_attachment_downloads`  (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `parent_table_id` bigint NULL DEFAULT NULL,
  `parent_table_name` varchar(60) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `attachment_url` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL,
  `attachment_type` varchar(55) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `channel_type` varchar(20) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `channel_sub_type` varchar(60) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `created_at` int UNSIGNED NULL DEFAULT 0,
  `processed_at` int NULL DEFAULT NULL,
  `attempts` int NULL DEFAULT 0,
  `is_processed` tinyint NULL DEFAULT 0,
  `error` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = COMPACT;

-- ----------------------------
-- Records of ccm_attachment_downloads
-- ----------------------------

-- ----------------------------
-- Table structure for ccm_fb_chat_replies
-- ----------------------------
DROP TABLE IF EXISTS `ccm_fb_chat_replies`;
CREATE TABLE `ccm_fb_chat_replies`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `page_id` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `fb_chat_session_id` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `fb_chat_id` bigint NULL DEFAULT NULL COMMENT 'Primary key for fb_chat table',
  `msg_id` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `social_from_id` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `social_from_name` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `social_to_id` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `social_to_name` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `message_text` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL,
  `fb_created_date` datetime NULL DEFAULT NULL,
  `created_at` int NULL DEFAULT NULL,
  `updated_at` int NULL DEFAULT NULL,
  `sent_at` int NULL DEFAULT NULL,
  `lead_id` bigint NULL DEFAULT 0,
  `is_processed` tinyint NULL DEFAULT 0,
  `extension` int NULL DEFAULT NULL,
  `reaction` varchar(40) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `reaction_user_id` int NULL DEFAULT NULL,
  `social_datetime` int NULL DEFAULT NULL,
  `is_attachment` tinyint NULL DEFAULT 0,
  `attachment_url` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `server_url` varchar(60) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `attempts` tinyint NULL DEFAULT 0,
  `api_response` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `idx_page_id`(`page_id` ASC) USING BTREE,
  INDEX `idx_session_id`(`fb_chat_session_id` ASC) USING BTREE,
  INDEX `idx_lead_id`(`lead_id` ASC) USING BTREE,
  INDEX `idx_is_processed`(`is_processed` ASC) USING BTREE,
  INDEX `idx_created_at`(`created_at` ASC) USING BTREE
) ENGINE = InnoDB CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = COMPACT;

-- ----------------------------
-- Records of ccm_fb_chat_replies
-- ----------------------------

-- ----------------------------
-- Table structure for ccm_fb_replies
-- ----------------------------
DROP TABLE IF EXISTS `ccm_fb_replies`;
CREATE TABLE `ccm_fb_replies`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `created_at` int NULL DEFAULT NULL,
  `lead_id` int NULL DEFAULT NULL,
  `skill` varchar(20) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL DEFAULT NULL,
  `extension` smallint NULL DEFAULT NULL,
  `page_id` varchar(20) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL DEFAULT NULL,
  `post_id` varchar(60) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL DEFAULT NULL,
  `fb_comment_id` bigint UNSIGNED NULL DEFAULT 0 COMMENT 'Primary key for fb_comments table',
  `action_type` enum('comment','like') CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL DEFAULT NULL,
  `source_interaction_type` enum('post','comment','comment-reply','message','message-reply') CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL DEFAULT NULL,
  `source_interaction_id` int NULL DEFAULT NULL COMMENT 'primary key of replied post ( fb_posts.id ) or comment ( fb_comments.id )',
  `source_social_id` varchar(60) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL DEFAULT NULL COMMENT 'fb social id of replied post ( fb_posts.post_id ) or comment ( fb_comments.comment_id )',
  `social_id` varchar(60) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL DEFAULT NULL COMMENT 'reply id return from facebook ( post / comment )',
  `message_body` text CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL,
  `is_attachment` tinyint NULL DEFAULT 0,
  `attachment_url` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL DEFAULT NULL,
  `server_url` varchar(60) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL DEFAULT NULL,
  `is_failed` tinyint NULL DEFAULT 0,
  `is_send` tinyint NULL DEFAULT 0,
  `sent_at` int NULL DEFAULT NULL,
  `attempts` tinyint NULL DEFAULT 0,
  `api_response` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `idx_lead_id`(`lead_id` ASC) USING BTREE
) ENGINE = InnoDB CHARACTER SET = utf8mb3 COLLATE = utf8mb3_general_ci ROW_FORMAT = COMPACT;

-- ----------------------------
-- Records of ccm_fb_replies
-- ----------------------------

-- ----------------------------
-- Table structure for ccm_insta_replies
-- ----------------------------
DROP TABLE IF EXISTS `ccm_insta_replies`;
CREATE TABLE `ccm_insta_replies`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `source_scrm_comment_id` bigint NULL DEFAULT 0,
  `created_at` int NULL DEFAULT NULL,
  `lead_id` bigint NULL DEFAULT NULL,
  `skill` varchar(20) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL DEFAULT NULL,
  `extension` smallint NULL DEFAULT NULL,
  `page_id` varchar(20) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL DEFAULT NULL,
  `post_id` varchar(60) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL DEFAULT NULL,
  `insta_comment_id` bigint UNSIGNED NULL DEFAULT 0 COMMENT 'Primary key for fb_comments table',
  `action_type` enum('comment','like') CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL DEFAULT NULL,
  `source_interaction_type` enum('post','comment','comment-reply','message','message-reply') CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL DEFAULT NULL,
  `source_interaction_id` int NULL DEFAULT NULL COMMENT 'primary key of replied post ( fb_posts.id ) or comment ( fb_comments.id )',
  `source_social_id` varchar(60) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL DEFAULT NULL COMMENT 'fb social id of replied post ( fb_posts.post_id ) or comment ( fb_comments.comment_id )',
  `social_reply_to` varchar(100) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL DEFAULT NULL,
  `social_id` varchar(60) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL DEFAULT NULL COMMENT 'reply id return from facebook ( post / comment )',
  `message_body` text CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL,
  `is_attachment` tinyint NULL DEFAULT 0,
  `is_failed` tinyint NULL DEFAULT 0,
  `is_send` tinyint NULL DEFAULT 0,
  `sent_at` int NULL DEFAULT NULL,
  `attempts` tinyint NULL DEFAULT 0,
  `api_response` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `idx_lead_id`(`lead_id` ASC) USING BTREE
) ENGINE = InnoDB CHARACTER SET = utf8mb3 COLLATE = utf8mb3_general_ci ROW_FORMAT = COMPACT;

-- ----------------------------
-- Records of ccm_insta_replies
-- ----------------------------

-- ----------------------------
-- Table structure for ccm_pending_leads
-- ----------------------------
DROP TABLE IF EXISTS `ccm_pending_leads`;
CREATE TABLE `ccm_pending_leads`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `lead_id` int NULL DEFAULT NULL,
  `time_id` int NULL DEFAULT 0,
  `modify_time` int NULL DEFAULT 0,
  `lead_time_id` int NULL DEFAULT 0,
  `lead_modify_time` int NULL DEFAULT 0,
  `fetch_time` int NULL DEFAULT NULL,
  `extension` int NULL DEFAULT NULL,
  `lead_table` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL DEFAULT NULL,
  `client_id` int NULL DEFAULT NULL,
  `campaign_id` int NULL DEFAULT NULL,
  `skill_id` int NULL DEFAULT NULL,
  `campaign_name` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL DEFAULT NULL,
  `queue` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL DEFAULT NULL,
  `hot_lead` tinyint(1) NULL DEFAULT NULL,
  `pending_lead_status` varchar(30) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL DEFAULT 'NEW',
  `disposition_id` int NULL DEFAULT 0,
  `sub_disposition` varchar(250) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL DEFAULT NULL,
  `channel_type` varchar(20) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL DEFAULT NULL,
  `channel_sub_type` varchar(250) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL DEFAULT NULL,
  `channel_type_id` int NULL DEFAULT 0,
  `channel_sub_type_id` int NULL DEFAULT 0,
  `gmt_offset` tinyint NULL DEFAULT 0,
  `status` varchar(30) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL DEFAULT NULL,
  `lead_priority` int NULL DEFAULT 0,
  `batch_no` int NULL DEFAULT 0,
  `queue_weight` int NULL DEFAULT 0,
  `dial_to_agent` int NULL DEFAULT 0,
  `dial_to_agent_only` tinyint(1) NULL DEFAULT 0,
  `factor_1` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT '',
  `factor_2` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT '',
  `SLA` int NULL DEFAULT 0,
  `display_group` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL DEFAULT NULL,
  `customer_id` int NULL DEFAULT 0,
  `customer_name` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL DEFAULT NULL,
  `cli` varchar(20) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT '0',
  `username` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `lead_subject` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `schedule_datetime` int NULL DEFAULT 0,
  `schedule_date` int NULL DEFAULT 0,
  `expiry_time` int NULL DEFAULT 0,
  `sla_breach_time` int NULL DEFAULT 0,
  `sla_threshold_time` int NULL DEFAULT 0,
  `updated_at` int NULL DEFAULT NULL,
  `expired_time` int NULL DEFAULT NULL,
  `dial_to_agent_expiry_time` int NULL DEFAULT NULL,
  `dial_to_agent_expired` enum('Yes','No') CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT 'No',
  `last_lead_status` varchar(20) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT '',
  `social_profile_id` varchar(60) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL COMMENT 'in case of facebook, it will be page_id',
  `last_schedule_datetime` int UNSIGNED NULL DEFAULT 0,
  `customer_account_id` varchar(60) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `no_of_interactions` mediumint UNSIGNED NOT NULL DEFAULT 1 COMMENT 'Only user interaction count. Do not include agent/admin replies\ndefault to 1 when pending lead entry is created',
  `profile_pic_url` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL,
  `social_profile_name` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `first_response_sla_setting` int NULL DEFAULT NULL,
  `first_response_sla_threshold_setting` int NULL DEFAULT NULL,
  `draft_expiry_time` int UNSIGNED NULL DEFAULT 0,
  `draft_expired` int UNSIGNED NULL DEFAULT 0,
  `created_by` int UNSIGNED NULL DEFAULT 0,
  `created_by_name` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 227105 CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = COMPACT;

-- ----------------------------
-- Records of ccm_pending_leads
-- ----------------------------

-- ----------------------------
-- Table structure for ccm_sms_messages_replies
-- ----------------------------
DROP TABLE IF EXISTS `ccm_sms_messages_replies`;
CREATE TABLE `ccm_sms_messages_replies`  (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `sms_messages_id` bigint UNSIGNED NULL DEFAULT NULL,
  `message_mask` varchar(60) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `short_code` mediumint NULL DEFAULT NULL,
  `prefix` varchar(10) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `short_code_prefix` varchar(20) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL COMMENT 'short code and prefix with delimiter _',
  `phone_no` varchar(30) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `msg_text` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL,
  `sms_sent_at` int NULL DEFAULT NULL,
  `created_at` int NULL DEFAULT NULL,
  `updated_at` int NULL DEFAULT NULL,
  `sent_at` int NULL DEFAULT NULL,
  `lead_id` bigint NULL DEFAULT 0,
  `is_processed` tinyint NULL DEFAULT 0,
  `extension` int NULL DEFAULT NULL,
  `reaction` varchar(40) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `reaction_user_id` int NULL DEFAULT NULL,
  `server_url` varchar(60) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `attempts` tinyint NULL DEFAULT 0,
  `api_response` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `api_smsbox_id` bigint UNSIGNED NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `idx_page_id`(`short_code_prefix` ASC) USING BTREE,
  INDEX `idx_lead_id`(`lead_id` ASC) USING BTREE,
  INDEX `idx_is_processed`(`is_processed` ASC) USING BTREE,
  INDEX `idx_created_at`(`created_at` ASC) USING BTREE
) ENGINE = InnoDB CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = COMPACT;

-- ----------------------------
-- Records of ccm_sms_messages_replies
-- ----------------------------

-- ----------------------------
-- Table structure for ccm_tw_chat_replies
-- ----------------------------
DROP TABLE IF EXISTS `ccm_tw_chat_replies`;
CREATE TABLE `ccm_tw_chat_replies`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `page_id` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `source_scrm_comment_id` bigint UNSIGNED NULL DEFAULT NULL,
  `tw_chat_id` bigint NULL DEFAULT NULL COMMENT 'Primary key for fb_chat table',
  `msg_id` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `source_msg_id` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `social_from_id` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `social_from_name` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `social_from_username` varchar(60) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `social_to_id` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `social_to_name` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `social_to_username` varchar(60) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `message_text` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL,
  `fb_created_date` datetime NULL DEFAULT NULL,
  `created_at` int NULL DEFAULT NULL,
  `updated_at` int NULL DEFAULT NULL,
  `sent_at` int NULL DEFAULT NULL,
  `lead_id` bigint NULL DEFAULT 0,
  `is_processed` tinyint NULL DEFAULT 0,
  `is_send` tinyint NULL DEFAULT 0,
  `extension` int NULL DEFAULT NULL,
  `reaction` varchar(40) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `reaction_user_id` int NULL DEFAULT NULL,
  `social_datetime` int NULL DEFAULT NULL,
  `attachment_url` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `server_url` varchar(60) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `is_attachment` tinyint NULL DEFAULT 0,
  `attempts` tinyint NULL DEFAULT 0,
  `is_failed` tinyint NULL DEFAULT NULL,
  `api_response` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `idx_page_id`(`page_id` ASC) USING BTREE,
  INDEX `idx_lead_id`(`lead_id` ASC) USING BTREE,
  INDEX `idx_is_processed`(`is_processed` ASC) USING BTREE,
  INDEX `idx_created_at`(`created_at` ASC) USING BTREE
) ENGINE = InnoDB CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = COMPACT;

-- ----------------------------
-- Records of ccm_tw_chat_replies
-- ----------------------------

-- ----------------------------
-- Table structure for ccm_tw_replies
-- ----------------------------
DROP TABLE IF EXISTS `ccm_tw_replies`;
CREATE TABLE `ccm_tw_replies`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `source_scrm_comment_id` bigint NULL DEFAULT NULL,
  `created_at` int NULL DEFAULT NULL,
  `lead_id` bigint NULL DEFAULT NULL,
  `skill` varchar(20) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL DEFAULT NULL,
  `extension` smallint NULL DEFAULT NULL,
  `page_id` varchar(20) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL DEFAULT NULL,
  `post_id` varchar(60) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL DEFAULT NULL,
  `tw_comment_id` bigint UNSIGNED NULL DEFAULT 0 COMMENT 'Primary key for fb_comments table',
  `action_type` enum('comment','like') CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL DEFAULT NULL,
  `source_interaction_type` enum('post','comment','comment-reply','message','message-reply') CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL DEFAULT NULL,
  `source_interaction_id` bigint NULL DEFAULT NULL COMMENT 'primary key of replied post ( fb_posts.id ) or comment ( fb_comments.id )',
  `source_social_id` varchar(60) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL DEFAULT NULL COMMENT 'fb social id of replied post ( fb_posts.post_id ) or comment ( fb_comments.comment_id )',
  `social_from_user` varchar(60) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL DEFAULT NULL,
  `social_reply_to` varchar(60) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL DEFAULT NULL,
  `social_id` varchar(60) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL DEFAULT NULL COMMENT 'reply id return from facebook ( post / comment )',
  `message_body` text CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL,
  `is_attachment` tinyint NULL DEFAULT 0,
  `is_failed` tinyint NULL DEFAULT 0,
  `is_send` tinyint NULL DEFAULT 0,
  `sent_at` int NULL DEFAULT NULL,
  `attempts` tinyint NULL DEFAULT 0,
  `api_response` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `idx_lead_id`(`lead_id` ASC) USING BTREE
) ENGINE = InnoDB CHARACTER SET = utf8mb3 COLLATE = utf8mb3_general_ci ROW_FORMAT = COMPACT;

-- ----------------------------
-- Records of ccm_tw_replies
-- ----------------------------

-- ----------------------------
-- Table structure for ccm_web_chat_replies
-- ----------------------------
DROP TABLE IF EXISTS `ccm_web_chat_replies`;
CREATE TABLE `ccm_web_chat_replies`  (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `web_chat_id` bigint UNSIGNED NULL DEFAULT NULL,
  `department_id` int UNSIGNED NULL DEFAULT NULL,
  `chat_session_id` bigint UNSIGNED NULL DEFAULT NULL,
  `from_id` bigint UNSIGNED NULL DEFAULT NULL,
  `from_name` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `to_id` bigint UNSIGNED NULL DEFAULT NULL,
  `to_name` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `msg_text` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL,
  `social_datetime` int NULL DEFAULT NULL,
  `created_at` int NULL DEFAULT NULL,
  `updated_at` int NULL DEFAULT NULL,
  `sent_at` int NULL DEFAULT NULL,
  `lead_id` bigint NULL DEFAULT 0,
  `is_processed` tinyint NULL DEFAULT 0,
  `extension` int NULL DEFAULT NULL,
  `reaction` varchar(40) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `reaction_user_id` int NULL DEFAULT NULL,
  `is_attachment` tinyint NULL DEFAULT 0,
  `attachment_url` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `server_url` varchar(60) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `attempts` tinyint NULL DEFAULT 0,
  `api_response` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `request_type` varchar(30) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT 'message',
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `idx_page_id`(`department_id` ASC) USING BTREE,
  INDEX `idx_session_id`(`chat_session_id` ASC) USING BTREE,
  INDEX `idx_lead_id`(`lead_id` ASC) USING BTREE,
  INDEX `idx_is_processed`(`is_processed` ASC) USING BTREE,
  INDEX `idx_created_at`(`created_at` ASC) USING BTREE
) ENGINE = InnoDB CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = COMPACT;

-- ----------------------------
-- Records of ccm_web_chat_replies
-- ----------------------------

-- ----------------------------
-- Table structure for ccm_yt_replies
-- ----------------------------
DROP TABLE IF EXISTS `ccm_yt_replies`;
CREATE TABLE `ccm_yt_replies`  (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `source_scrm_comment_id` bigint UNSIGNED NULL DEFAULT NULL,
  `created_at` int NULL DEFAULT NULL,
  `lead_id` bigint NULL DEFAULT NULL,
  `skill` varchar(20) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL DEFAULT NULL,
  `extension` smallint NULL DEFAULT NULL,
  `page_id` varchar(20) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL DEFAULT NULL,
  `post_id` varchar(60) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL DEFAULT NULL,
  `yt_comment_id` bigint UNSIGNED NULL DEFAULT 0 COMMENT 'Primary key for yt_comments table',
  `action_type` enum('comment','like') CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL DEFAULT NULL,
  `source_interaction_type` enum('post','comment','comment-reply','message','message-reply') CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL DEFAULT NULL,
  `source_interaction_id` bigint NULL DEFAULT NULL COMMENT 'primary key of replied post ( yt_posts.id ) or comment ( yt_comments.id )',
  `source_social_id` varchar(60) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL DEFAULT NULL COMMENT 'yt social id of replied post ( yt_posts.post_id ) or comment ( fb_comments.comment_id )',
  `social_id` varchar(60) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL DEFAULT NULL COMMENT 'reply id return from youtube(  comment )',
  `message_body` text CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL,
  `is_failed` tinyint NULL DEFAULT 0,
  `is_send` tinyint NULL DEFAULT 0,
  `sent_at` int NULL DEFAULT NULL,
  `attempts` tinyint NULL DEFAULT 0,
  `api_response` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `idx_lead_id`(`lead_id` ASC) USING BTREE
) ENGINE = InnoDB CHARACTER SET = utf8mb3 COLLATE = utf8mb3_general_ci ROW_FORMAT = COMPACT;

-- ----------------------------
-- Records of ccm_yt_replies
-- ----------------------------

-- ----------------------------
-- Table structure for ccms_customer_es_1253
-- ----------------------------
DROP TABLE IF EXISTS `ccms_customer_es_1253`;
CREATE TABLE `ccms_customer_es_1253`  (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `system_time` bigint UNSIGNED NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 116405 CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = COMPACT;

-- ----------------------------
-- Records of ccms_customer_es_1253
-- ----------------------------

-- ----------------------------
-- Table structure for cities
-- ----------------------------
DROP TABLE IF EXISTS `cities`;
CREATE TABLE `cities`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `active` enum('Y','N') CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT 'Y',
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 730 CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = COMPACT;

-- ----------------------------
-- Records of cities
-- ----------------------------

-- ----------------------------
-- Table structure for client_settings
-- ----------------------------
DROP TABLE IF EXISTS `client_settings`;
CREATE TABLE `client_settings`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `label` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `key` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `value` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `key`(`key` ASC) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 4 CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = COMPACT;

-- ----------------------------
-- Records of client_settings
-- ----------------------------

-- ----------------------------
-- Table structure for csat_feedback
-- ----------------------------
DROP TABLE IF EXISTS `csat_feedback`;
CREATE TABLE `csat_feedback`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `time_id` int NULL DEFAULT NULL,
  `lead_id` int NULL DEFAULT NULL,
  `csat_id` int NULL DEFAULT NULL,
  `agent_id` int NULL DEFAULT NULL,
  `cli` varchar(20) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `call_id` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `client_id` int NULL DEFAULT NULL,
  `skill_id` int NULL DEFAULT NULL,
  `skill` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `csat_input` int NULL DEFAULT NULL,
  `csat_label` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `csat_group` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `csat_score` int NULL DEFAULT NULL,
  `call_type` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `disposition` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `valid_input` enum('Y','N') CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT 'N',
  `processed_at` int NULL DEFAULT 0,
  `customer_id` int UNSIGNED NULL DEFAULT 0,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `idx_lead_id`(`lead_id` ASC) USING BTREE,
  INDEX `idx_time_id`(`time_id` ASC) USING BTREE,
  INDEX `idx_csat_id`(`csat_id` ASC) USING BTREE,
  INDEX `idx_processed_at`(`processed_at` ASC) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 31033 CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = COMPACT;

-- ----------------------------
-- Records of csat_feedback
-- ----------------------------

-- ----------------------------
-- Table structure for ds_assignments
-- ----------------------------
DROP TABLE IF EXISTS `ds_assignments`;
CREATE TABLE `ds_assignments`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `category_id` int UNSIGNED NULL DEFAULT NULL,
  `campaign_id` int UNSIGNED NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 10 CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = COMPACT;

-- ----------------------------
-- Records of ds_assignments
-- ----------------------------

-- ----------------------------
-- Table structure for ds_categories
-- ----------------------------
DROP TABLE IF EXISTS `ds_categories`;
CREATE TABLE `ds_categories`  (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `time_id` int UNSIGNED NULL DEFAULT NULL,
  `name` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `short_description` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL,
  `parent_id` int UNSIGNED NULL DEFAULT 0,
  `order` int UNSIGNED NULL DEFAULT NULL,
  `client_id` int UNSIGNED NULL DEFAULT NULL,
  `is_public` enum('Y','N') CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT 'Y',
  `is_publish` enum('Y','N') CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT 'Y',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `category_type_id` int NULL DEFAULT NULL,
  `category_type_name` varchar(110) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 4 CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = COMPACT;

-- ----------------------------
-- Records of ds_categories
-- ----------------------------

-- ----------------------------
-- Table structure for ds_documents
-- ----------------------------
DROP TABLE IF EXISTS `ds_documents`;
CREATE TABLE `ds_documents`  (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `time_id` int UNSIGNED NULL DEFAULT NULL,
  `client_id` int NULL DEFAULT NULL,
  `category_id` int UNSIGNED NULL DEFAULT NULL,
  `title` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `short_description` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL,
  `keywords` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL,
  `created_by` int NULL DEFAULT NULL,
  `update_time_id` int UNSIGNED NULL DEFAULT NULL,
  `updated_by` int UNSIGNED NULL DEFAULT NULL,
  `expiry_time_id` int UNSIGNED NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `is_publish` enum('Y','N') CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT 'N',
  `file_path` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL,
  `total_views` int UNSIGNED NULL DEFAULT 0,
  `total_helpful` int UNSIGNED NULL DEFAULT 0,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 4 CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = COMPACT;

-- ----------------------------
-- Records of ds_documents
-- ----------------------------

-- ----------------------------
-- Table structure for email_attachment
-- ----------------------------
DROP TABLE IF EXISTS `email_attachment`;
CREATE TABLE `email_attachment`  (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `social_type` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `page_id` varchar(60) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `parent_id` bigint UNSIGNED NULL DEFAULT NULL,
  `from_email` varchar(60) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL COMMENT 'from/sender email address',
  `social_id` varchar(60) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `attachment_url` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL,
  `video_img_source` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL,
  `download_path` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `file_name` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `attachment_type` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `is_downloaded` tinyint(1) NULL DEFAULT 0,
  `client_id` int NULL DEFAULT NULL,
  `download_logs` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `download_time` int NULL DEFAULT NULL,
  `is_processed` tinyint NULL DEFAULT 0,
  `lead_id` bigint UNSIGNED NULL DEFAULT NULL,
  `file_title` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `created_at` int NULL DEFAULT NULL,
  `email_type` enum('inbound','outbound') CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT 'inbound',
  `disposition` varchar(128) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `idx_page_id`(`page_id` ASC) USING BTREE,
  INDEX `idx_resource_id`(`social_id` ASC) USING BTREE,
  INDEX `idx_lead_id`(`lead_id` ASC) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 906104 CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = COMPACT;

-- ----------------------------
-- Records of email_attachment
-- ----------------------------

-- ----------------------------
-- Table structure for escalation_matrix
-- ----------------------------
DROP TABLE IF EXISTS `escalation_matrix`;
CREATE TABLE `escalation_matrix`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_ids` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL,
  `region_ids` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL,
  `campus_ids` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL,
  `hours` double NULL DEFAULT NULL,
  `tat` double NULL DEFAULT NULL,
  `level` int NULL DEFAULT NULL,
  `type_id` int NULL DEFAULT NULL,
  `type` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `created_at` int NULL DEFAULT NULL,
  `created_by` int NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 181863 CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = COMPACT;

-- ----------------------------
-- Records of escalation_matrix
-- ----------------------------

-- ----------------------------
-- Table structure for escalation_matrix_inprocess
-- ----------------------------
DROP TABLE IF EXISTS `escalation_matrix_inprocess`;
CREATE TABLE `escalation_matrix_inprocess`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_ids` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL,
  `region_ids` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL,
  `campus_ids` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL,
  `hours` double NULL DEFAULT NULL,
  `tat` double NULL DEFAULT NULL,
  `level` int NULL DEFAULT NULL,
  `type_id` int NULL DEFAULT NULL,
  `type` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `created_at` int NULL DEFAULT NULL,
  `created_by` int NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 21235 CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of escalation_matrix_inprocess
-- ----------------------------

-- ----------------------------
-- Table structure for escalation_matrix_internal
-- ----------------------------
DROP TABLE IF EXISTS `escalation_matrix_internal`;
CREATE TABLE `escalation_matrix_internal`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_ids` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL,
  `region_ids` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL,
  `campus_ids` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL,
  `hours` double NULL DEFAULT NULL,
  `tat` double NULL DEFAULT NULL,
  `level` int NULL DEFAULT NULL,
  `type_id` int NULL DEFAULT NULL,
  `type` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `created_at` int NULL DEFAULT NULL,
  `created_by` int NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 144751 CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of escalation_matrix_internal
-- ----------------------------

-- ----------------------------
-- Table structure for escalation_matrix_log
-- ----------------------------
DROP TABLE IF EXISTS `escalation_matrix_log`;
CREATE TABLE `escalation_matrix_log`  (
  `log_id` int NOT NULL AUTO_INCREMENT,
  `id` int NULL DEFAULT NULL,
  `user_ids` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL,
  `region_ids` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL,
  `campus_ids` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL,
  `hours` double NULL DEFAULT NULL,
  `tat` double NULL DEFAULT NULL,
  `level` int NULL DEFAULT NULL,
  `type_id` int NULL DEFAULT NULL,
  `type` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `created_at` int NULL DEFAULT NULL,
  `created_by` int NULL DEFAULT NULL,
  `log_time_id` int NULL DEFAULT NULL,
  `log_action` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `log_created_by` int NULL DEFAULT NULL,
  PRIMARY KEY (`log_id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 202051 CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = COMPACT;

-- ----------------------------
-- Records of escalation_matrix_log
-- ----------------------------

-- ----------------------------
-- Table structure for faq_assignments
-- ----------------------------
DROP TABLE IF EXISTS `faq_assignments`;
CREATE TABLE `faq_assignments`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `faq_id` int NULL DEFAULT NULL,
  `client_id` int NOT NULL,
  `client_campaign_id` int NOT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 44 CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = COMPACT;

-- ----------------------------
-- Records of faq_assignments
-- ----------------------------

-- ----------------------------
-- Table structure for faq_details
-- ----------------------------
DROP TABLE IF EXISTS `faq_details`;
CREATE TABLE `faq_details`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `question` tinytext CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL,
  `answer` longtext CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL,
  `faq_id` int NULL DEFAULT NULL,
  `faq_name` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `client_id` int NULL DEFAULT NULL,
  `is_active` enum('Y','N') CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `created_at` int NULL DEFAULT NULL,
  `created_by` int NULL DEFAULT NULL,
  `updated_at` int NULL DEFAULT NULL,
  `updated_by` int NULL DEFAULT NULL,
  `total_views` int NULL DEFAULT 0,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 84 CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = COMPACT;

-- ----------------------------
-- Records of faq_details
-- ----------------------------

-- ----------------------------
-- Table structure for faqs
-- ----------------------------
DROP TABLE IF EXISTS `faqs`;
CREATE TABLE `faqs`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `client_id` int NULL DEFAULT NULL,
  `description` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL,
  `is_active` enum('Y','N') CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT 'Y',
  `created_at` int NULL DEFAULT NULL,
  `created_by` int NULL DEFAULT NULL,
  `updated_at` int NULL DEFAULT NULL,
  `updated_by` int NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 18 CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = COMPACT;

-- ----------------------------
-- Records of faqs
-- ----------------------------

-- ----------------------------
-- Table structure for fb_attachment
-- ----------------------------
DROP TABLE IF EXISTS `fb_attachment`;
CREATE TABLE `fb_attachment`  (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `social_type` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `page_id` varchar(60) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `parent_id` bigint UNSIGNED NULL DEFAULT NULL,
  `social_id` varchar(60) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `attachment_url` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL,
  `video_img_source` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL,
  `download_path` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `file_name` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `attachment_type` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `is_downloaded` tinyint(1) NULL DEFAULT 0,
  `client_id` int NULL DEFAULT NULL,
  `download_logs` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `download_time` int NULL DEFAULT NULL,
  `is_processed` tinyint NULL DEFAULT 0,
  `lead_id` bigint UNSIGNED NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `idx_page_id`(`page_id` ASC) USING BTREE,
  INDEX `idx_resource_id`(`social_id` ASC) USING BTREE,
  INDEX `idx_lead_id`(`lead_id` ASC) USING BTREE,
  INDEX `idx_parent_id`(`parent_id` ASC) USING BTREE
) ENGINE = InnoDB CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of fb_attachment
-- ----------------------------

-- ----------------------------
-- Table structure for fb_chat
-- ----------------------------
DROP TABLE IF EXISTS `fb_chat`;
CREATE TABLE `fb_chat`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `page_owner_id` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `page_id` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `page_name` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `fb_chat_session_id` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `msg_id` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `social_from_id` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `social_from_name` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `social_to_id` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `social_to_name` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `message_text` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL,
  `social_datetime` int UNSIGNED NULL DEFAULT NULL,
  `from_profile_pic` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL,
  `is_from_verified` tinyint UNSIGNED NULL DEFAULT NULL,
  `ccm_page_id` int UNSIGNED NULL DEFAULT NULL,
  `created_at` int UNSIGNED NULL DEFAULT NULL,
  `updated_at` int UNSIGNED NULL DEFAULT NULL,
  `lead_id` bigint UNSIGNED NULL DEFAULT 0,
  `is_read` tinyint UNSIGNED NULL DEFAULT 0,
  `extension` int UNSIGNED NULL DEFAULT NULL,
  `is_owner` tinyint UNSIGNED NULL DEFAULT 0,
  `read_time` int NULL DEFAULT 0,
  `reaction` varchar(40) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `reaction_user_id` int UNSIGNED NULL DEFAULT NULL,
  `is_attachment` tinyint NULL DEFAULT 0,
  `internal_tags` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL,
  `internal_sentiment` varchar(16) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `response_text` varchar(25) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `status` varchar(20) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT 'NEW',
  `agent_name` varchar(20) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `idx_page_id`(`page_id` ASC) USING BTREE,
  INDEX `idx_session_id`(`fb_chat_session_id` ASC) USING BTREE,
  INDEX `idx_lead_id`(`lead_id` ASC) USING BTREE,
  INDEX `idx_is_read`(`is_read` ASC) USING BTREE
) ENGINE = InnoDB CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = COMPACT;

-- ----------------------------
-- Records of fb_chat
-- ----------------------------

-- ----------------------------
-- Table structure for fb_comments
-- ----------------------------
DROP TABLE IF EXISTS `fb_comments`;
CREATE TABLE `fb_comments`  (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `created_at` int UNSIGNED NULL DEFAULT NULL,
  `updated_at` int UNSIGNED NULL DEFAULT NULL,
  `skill_name` varchar(40) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `social_datetime` int UNSIGNED NULL DEFAULT NULL,
  `type` varchar(20) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL COMMENT 'comment/comment-reply/message/message-reply',
  `page_id` varchar(60) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `page_name` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `post_id` varchar(60) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `comment_id` varchar(60) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL COMMENT 'unique social id from social media',
  `comment_parent_id` varchar(60) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `social_body` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL COMMENT 'contents/text',
  `is_attachment` tinyint UNSIGNED NULL DEFAULT 0,
  `social_attachment_url` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL,
  `ccm_attachment_url` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL,
  `social_from_id` bigint NULL DEFAULT NULL,
  `social_from_name` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `is_owner` tinyint UNSIGNED NULL DEFAULT NULL COMMENT 'entity is by admin/user etc.',
  `no_of_interactions` int UNSIGNED NULL DEFAULT 0,
  `no_of_likes` int UNSIGNED NULL DEFAULT NULL COMMENT 'count of likes',
  `no_of_shares` int NULL DEFAULT 0,
  `last_agent` int NULL DEFAULT 0,
  `agent_name` varchar(20) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `lead_id` bigint UNSIGNED NULL DEFAULT 0,
  `status` varchar(20) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT 'NEW',
  `is_lead_parsed` tinyint UNSIGNED NULL DEFAULT NULL,
  `permalink_url` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `internal_tags` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL,
  `social_tags` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL,
  `internal_sentiment` varchar(16) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `response_text` varchar(25) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `from_profile_pic` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `idx_create_at`(`created_at` ASC) USING BTREE,
  INDEX `idx_updated_at`(`updated_at` ASC) USING BTREE,
  INDEX `idx_lead_id`(`lead_id` ASC) USING BTREE,
  INDEX `idx_social_id`(`comment_id` ASC) USING BTREE,
  INDEX `idx_parent_id`(`post_id` ASC) USING BTREE
) ENGINE = InnoDB CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = COMPACT;

-- ----------------------------
-- Records of fb_comments
-- ----------------------------

-- ----------------------------
-- Table structure for fb_posts
-- ----------------------------
DROP TABLE IF EXISTS `fb_posts`;
CREATE TABLE `fb_posts`  (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `created_at` int UNSIGNED NULL DEFAULT NULL,
  `updated_at` int UNSIGNED NULL DEFAULT NULL,
  `ccm_campaign_id` int UNSIGNED NULL DEFAULT NULL,
  `skill_name` varchar(40) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `social_datetime` int UNSIGNED NULL DEFAULT NULL,
  `page_id` varchar(60) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `page_name` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `post_id` varchar(60) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL COMMENT 'unique social id from social media',
  `social_body` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL COMMENT 'contents/text',
  `is_attachment` tinyint UNSIGNED NULL DEFAULT NULL,
  `social_attachment_url` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL,
  `ccm_attachment_url` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL,
  `social_from_id` bigint NULL DEFAULT NULL,
  `social_from_name` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `is_owner` tinyint UNSIGNED NULL DEFAULT NULL COMMENT 'entity is by admin/user etc.',
  `no_of_interactions` int UNSIGNED NULL DEFAULT NULL,
  `no_of_likes` int UNSIGNED NULL DEFAULT NULL COMMENT 'count of likes',
  `no_of_shares` int NULL DEFAULT NULL,
  `last_agent` int NULL DEFAULT NULL,
  `lead_id` bigint UNSIGNED NULL DEFAULT 0,
  `status` varchar(20) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT 'NEW',
  `permalink_url` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `internal_tags` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL,
  `social_tags` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL,
  `internal_sentiment` varchar(16) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NULL DEFAULT NULL,
  `response_text` varchar(25) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NULL DEFAULT NULL,
  `type` varchar(10) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT 'post',
  `from_profile_pic` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `idx_create_at`(`created_at` ASC) USING BTREE,
  INDEX `idx_updated_at`(`updated_at` ASC) USING BTREE,
  INDEX `idx_lead_id`(`lead_id` ASC) USING BTREE,
  INDEX `idx_social_id`(`post_id` ASC) USING BTREE,
  INDEX `idx_parent_id`(`page_id` ASC) USING BTREE
) ENGINE = InnoDB CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = COMPACT;

-- ----------------------------
-- Records of fb_posts
-- ----------------------------

-- ----------------------------
-- Table structure for fb_unique_check
-- ----------------------------
DROP TABLE IF EXISTS `fb_unique_check`;
CREATE TABLE `fb_unique_check`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `source_id` varchar(60) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `source_type` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `id_unique`(`source_id` ASC) USING BTREE
) ENGINE = InnoDB CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of fb_unique_check
-- ----------------------------

-- ----------------------------
-- Table structure for holidays
-- ----------------------------
DROP TABLE IF EXISTS `holidays`;
CREATE TABLE `holidays`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `description` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL DEFAULT NULL,
  `holiday_date` date NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 9 CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = COMPACT;

-- ----------------------------
-- Records of holidays
-- ----------------------------

-- ----------------------------
-- Table structure for insta_attachment
-- ----------------------------
DROP TABLE IF EXISTS `insta_attachment`;
CREATE TABLE `insta_attachment`  (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `social_type` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `page_id` varchar(60) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `parent_id` bigint UNSIGNED NULL DEFAULT NULL,
  `social_id` varchar(60) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `attachment_url` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL,
  `video_img_source` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL,
  `download_path` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `file_name` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `attachment_type` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `is_downloaded` tinyint(1) NULL DEFAULT 0,
  `client_id` int NULL DEFAULT NULL,
  `download_logs` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `download_time` int NULL DEFAULT NULL,
  `is_processed` tinyint NULL DEFAULT 0,
  `lead_id` bigint UNSIGNED NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `idx_page_id`(`page_id` ASC) USING BTREE,
  INDEX `idx_resource_id`(`social_id` ASC) USING BTREE,
  INDEX `idx_lead_id`(`lead_id` ASC) USING BTREE
) ENGINE = InnoDB CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of insta_attachment
-- ----------------------------

-- ----------------------------
-- Table structure for insta_comments
-- ----------------------------
DROP TABLE IF EXISTS `insta_comments`;
CREATE TABLE `insta_comments`  (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `created_at` int UNSIGNED NULL DEFAULT NULL,
  `updated_at` int UNSIGNED NULL DEFAULT NULL,
  `skill_name` varchar(40) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `social_datetime` int UNSIGNED NULL DEFAULT NULL,
  `type` varchar(20) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL COMMENT 'comment/comment-reply/message/message-reply',
  `page_id` varchar(60) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `post_id` varchar(60) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `comment_id` varchar(60) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL COMMENT 'unique social id from social media',
  `comment_parent_id` varchar(60) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `social_body` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL COMMENT 'contents/text',
  `is_attachment` tinyint NULL DEFAULT NULL,
  `social_from_id` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `social_from_name` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `social_reply_to` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `is_owner` tinyint UNSIGNED NULL DEFAULT NULL COMMENT 'entity is by admin/user etc.',
  `no_of_interactions` int UNSIGNED NULL DEFAULT NULL,
  `no_of_likes` int UNSIGNED NULL DEFAULT NULL COMMENT 'count of likes',
  `no_of_shares` int NULL DEFAULT NULL,
  `last_agent` int NULL DEFAULT NULL,
  `agent_name` varchar(20) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `lead_id` bigint UNSIGNED NULL DEFAULT 0,
  `status` varchar(20) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT 'NEW',
  `is_lead_parsed` tinyint UNSIGNED NULL DEFAULT NULL,
  `permalink_url` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `internal_tags` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL,
  `social_tags` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL,
  `internal_sentiment` varchar(16) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `response_text` varchar(25) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `scrm_comment_id` bigint UNSIGNED NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `idx_create_at`(`created_at` ASC) USING BTREE,
  INDEX `idx_updated_at`(`updated_at` ASC) USING BTREE,
  INDEX `idx_lead_id`(`lead_id` ASC) USING BTREE,
  INDEX `idx_social_id`(`comment_id` ASC) USING BTREE,
  INDEX `idx_parent_id`(`post_id` ASC) USING BTREE
) ENGINE = InnoDB CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = COMPACT;

-- ----------------------------
-- Records of insta_comments
-- ----------------------------

-- ----------------------------
-- Table structure for insta_posts
-- ----------------------------
DROP TABLE IF EXISTS `insta_posts`;
CREATE TABLE `insta_posts`  (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `created_at` int UNSIGNED NULL DEFAULT NULL,
  `updated_at` int UNSIGNED NULL DEFAULT NULL,
  `ccm_campaign_id` int UNSIGNED NULL DEFAULT NULL,
  `skill_name` varchar(40) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `social_datetime` int UNSIGNED NULL DEFAULT NULL,
  `post_id` varchar(60) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL COMMENT 'unique social id from social media',
  `page_id` varchar(60) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `ig_id` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `social_body` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL COMMENT 'contents/text',
  `short_code` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `is_attachment` tinyint UNSIGNED NULL DEFAULT NULL,
  `attachment_type` varchar(15) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `social_attachment_url` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL,
  `ccm_attachment_url` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL,
  `social_from_id` bigint NULL DEFAULT NULL,
  `social_from_name` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `is_owner` tinyint UNSIGNED NULL DEFAULT NULL COMMENT 'entity is by admin/user etc.',
  `no_of_interactions` int UNSIGNED NULL DEFAULT NULL,
  `no_of_likes` int UNSIGNED NULL DEFAULT NULL COMMENT 'count of likes',
  `no_of_shares` int NULL DEFAULT NULL,
  `last_agent` int NULL DEFAULT NULL,
  `lead_id` bigint UNSIGNED NULL DEFAULT 0,
  `status` varchar(20) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT 'NEW',
  `permalink_url` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `internal_tags` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL,
  `social_tags` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL,
  `internal_sentiment` varbinary(16) NULL DEFAULT NULL,
  `response_text` varbinary(25) NULL DEFAULT NULL,
  `type` varchar(10) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT 'post',
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `idx_create_at`(`created_at` ASC) USING BTREE,
  INDEX `idx_updated_at`(`updated_at` ASC) USING BTREE,
  INDEX `idx_lead_id`(`lead_id` ASC) USING BTREE,
  INDEX `idx_social_id`(`post_id` ASC) USING BTREE,
  INDEX `idx_parent_id`(`page_id` ASC) USING BTREE
) ENGINE = InnoDB CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = COMPACT;

-- ----------------------------
-- Records of insta_posts
-- ----------------------------

-- ----------------------------
-- Table structure for kb_assignments
-- ----------------------------
DROP TABLE IF EXISTS `kb_assignments`;
CREATE TABLE `kb_assignments`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `category_id` int UNSIGNED NULL DEFAULT NULL,
  `campaign_id` int UNSIGNED NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 48 CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = COMPACT;

-- ----------------------------
-- Records of kb_assignments
-- ----------------------------

-- ----------------------------
-- Table structure for kb_categories
-- ----------------------------
DROP TABLE IF EXISTS `kb_categories`;
CREATE TABLE `kb_categories`  (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `client_id` int UNSIGNED NULL DEFAULT NULL,
  `time_id` int UNSIGNED NULL DEFAULT NULL,
  `name` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `short_description` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL,
  `parent_id` int UNSIGNED NULL DEFAULT 0,
  `order` int UNSIGNED NULL DEFAULT NULL,
  `is_public` enum('Y','N') CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT 'Y',
  `is_publish` enum('Y','N') CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT 'Y',
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 17 CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = COMPACT;

-- ----------------------------
-- Records of kb_categories
-- ----------------------------

-- ----------------------------
-- Table structure for kb_content_contributors
-- ----------------------------
DROP TABLE IF EXISTS `kb_content_contributors`;
CREATE TABLE `kb_content_contributors`  (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `content_id` int UNSIGNED NULL DEFAULT NULL,
  `updated_by` int NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 4 CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = COMPACT;

-- ----------------------------
-- Records of kb_content_contributors
-- ----------------------------

-- ----------------------------
-- Table structure for kb_contents
-- ----------------------------
DROP TABLE IF EXISTS `kb_contents`;
CREATE TABLE `kb_contents`  (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `time_id` int UNSIGNED NULL DEFAULT NULL,
  `client_id` int NULL DEFAULT NULL,
  `category_id` int UNSIGNED NULL DEFAULT NULL,
  `title` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `short_description` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL,
  `version` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `content` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL,
  `created_by` int NULL DEFAULT NULL,
  `update_time_id` int UNSIGNED NULL DEFAULT NULL,
  `updated_by` int UNSIGNED NULL DEFAULT NULL,
  `expiry_time_id` int UNSIGNED NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `is_publish` enum('Y','N') CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT 'N',
  `total_views` int UNSIGNED NULL DEFAULT 0,
  `total_helpful` int UNSIGNED NULL DEFAULT 0,
  `total_unhelpful` int UNSIGNED NULL DEFAULT 0,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 19 CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = COMPACT;

-- ----------------------------
-- Records of kb_contents
-- ----------------------------

-- ----------------------------
-- Table structure for kb_contents_versions
-- ----------------------------
DROP TABLE IF EXISTS `kb_contents_versions`;
CREATE TABLE `kb_contents_versions`  (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `time_id` int UNSIGNED NULL DEFAULT NULL,
  `content_id` int UNSIGNED NULL DEFAULT NULL,
  `client_id` int NULL DEFAULT NULL,
  `title` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `short_description` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL,
  `version` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `content` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL,
  `created_by` int UNSIGNED NULL DEFAULT NULL,
  `update_time_id` int UNSIGNED NULL DEFAULT NULL,
  `updated_by` int UNSIGNED NULL DEFAULT NULL,
  `expiry_time_id` int UNSIGNED NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `is_publish` enum('Y','N') CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT 'N',
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = COMPACT;

-- ----------------------------
-- Records of kb_contents_versions
-- ----------------------------

-- ----------------------------
-- Table structure for kb_object_upload
-- ----------------------------
DROP TABLE IF EXISTS `kb_object_upload`;
CREATE TABLE `kb_object_upload`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `client_id` int NULL DEFAULT NULL,
  `file_name` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL,
  `file_path` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL,
  `file_type` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `tags` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL,
  `is_active` enum('Y','N') CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT 'Y',
  `created_at` int NULL DEFAULT NULL,
  `created_by` int NULL DEFAULT NULL,
  `modify_at` int NULL DEFAULT NULL,
  `modify_by` int NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = COMPACT;

-- ----------------------------
-- Records of kb_object_upload
-- ----------------------------

-- ----------------------------
-- Table structure for menus
-- ----------------------------
DROP TABLE IF EXISTS `menus`;
CREATE TABLE `menus`  (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `display_name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `icon` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `description` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `route_name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `permission` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `super_admin` tinyint(1) NOT NULL DEFAULT 0,
  `active` tinyint(1) NOT NULL DEFAULT 0,
  `parent_id` int NOT NULL DEFAULT 0,
  `order` int NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 84 CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = COMPACT;

-- ----------------------------
-- Records of menus
-- ----------------------------
INSERT INTO `menus` VALUES (1, 'Roles', 'Roles', 'rocket', 'Manage Roles', '#', 'manage_roles', 1, 1, 0, 4, NULL, '2019-10-09 17:46:24');
INSERT INTO `menus` VALUES (2, 'Add Role', 'Add Role', 'plus', 'Add Role', 'roles.create', 'add_new_role', 1, 1, 1, 6, NULL, '2019-10-09 17:46:24');
INSERT INTO `menus` VALUES (3, 'Permissions', 'Permissions', 'lock', 'Permissions', 'manage_permissions', 'manage_permissions', 1, 1, 0, 7, NULL, '2019-10-09 17:46:24');
INSERT INTO `menus` VALUES (4, 'Add Permission', 'Add Permission', 'plus', 'Add Permission', 'permissions.create', 'add_new_permission', 1, 1, 3, 9, NULL, '2019-10-09 17:46:24');
INSERT INTO `menus` VALUES (5, 'Users', 'Users', 'users', 'Users', 'users.index', 'manage_users', 1, 1, 0, 10, NULL, '2023-08-11 15:32:08');
INSERT INTO `menus` VALUES (6, 'Add User', 'Add User', 'plus', 'Add User', 'users.create', 'add_new_user', 1, 1, 5, 12, NULL, '2019-10-09 17:46:24');
INSERT INTO `menus` VALUES (7, 'Users List', 'Users List', 'list', 'View Users List', 'users.index', 'view_users_list', 1, 1, 5, 11, NULL, '2019-10-09 17:46:24');
INSERT INTO `menus` VALUES (8, 'Menus', 'Menus', 'th-list', 'Menu management', 'menus.index', 'manage_menus', 1, 1, 0, 13, '2017-07-20 13:04:52', '2019-10-09 17:46:24');
INSERT INTO `menus` VALUES (9, 'Add Menu', 'Add Menu', 'plus', 'Add new menu item', 'menus.create', 'add_new_menu', 1, 1, 8, 15, '2017-07-20 13:06:26', '2019-10-09 17:46:24');
INSERT INTO `menus` VALUES (10, 'Menu Listing', 'Menu Listing', 'list', 'View Menu List', 'menus.index', 'view_menus_list', 1, 1, 8, 14, '2017-07-21 06:52:25', '2019-10-09 17:46:24');
INSERT INTO `menus` VALUES (11, 'Role Listing', 'Role Listing', 'list', 'View roles listing', 'roles.index', 'view_roles_list', 1, 1, 1, 5, '2017-07-21 10:07:06', '2019-10-09 17:46:24');
INSERT INTO `menus` VALUES (12, 'Permissions List', 'Permissions List', 'list', 'View permissions listing', 'permissions.index', 'view_permissions_list', 1, 1, 3, 8, '2017-07-21 10:09:50', '2019-10-09 17:46:24');
INSERT INTO `menus` VALUES (13, 'Reorder Menu Items', 'Reorder Menu Items', 'random', 'Change the order of the menu items', 'menus.create', 'add_new_menu', 1, 1, 8, 16, '2018-01-19 06:58:36', '2019-10-09 17:46:24');
INSERT INTO `menus` VALUES (31, 'Dashboard', 'Dashboard', 'pie-chart', 'Dashboard view', 'exec_dashboard', 'view_dashboard', 0, 1, 0, 1, NULL, '2020-10-08 18:49:39');

-- ----------------------------
-- Table structure for nonvoice_stats
-- ----------------------------
DROP TABLE IF EXISTS `nonvoice_stats`;
CREATE TABLE `nonvoice_stats`  (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `pending_lead_id` bigint UNSIGNED NULL DEFAULT NULL,
  `lead_id` bigint UNSIGNED NULL DEFAULT 0,
  `lead_table` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `parent_lead_id` bigint UNSIGNED NULL DEFAULT NULL,
  `lead_time_id` int NULL DEFAULT NULL,
  `pending_lead_time_id` int NULL DEFAULT NULL,
  `manual_id` varchar(30) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `lead_subject` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `lead_fetch_time` int NULL DEFAULT NULL COMMENT 'Time when agent started working on it. User time Id will be considered as lead fetch time',
  `updated_at` int NULL DEFAULT NULL,
  `deleted_at` int NULL DEFAULT NULL,
  `lead_disposed_time` int NULL DEFAULT NULL,
  `time_spent_sec` int NULL DEFAULT NULL,
  `diplay_group` varchar(30) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `schedule_date_time` int NULL DEFAULT NULL,
  `schedule_date` int NULL DEFAULT NULL,
  `sla_breach_time` int NULL DEFAULT NULL,
  `sla_threshold_time` int NULL DEFAULT NULL,
  `dial_to_agent_expiry_time` int NULL DEFAULT NULL,
  `dial_to_agent_expired` enum('Yes','No') CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT 'No',
  `sla_breached` enum('Yes','No') CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT 'No',
  `expiry_time` int NULL DEFAULT 0,
  `expired_time` int NULL DEFAULT 0,
  `no_of_interactions` int NULL DEFAULT NULL COMMENT 'unresponded comments',
  `no_of_replies` int NULL DEFAULT NULL COMMENT 'replies sent',
  `extension` int NULL DEFAULT NULL,
  `agent_ip` varchar(20) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `wrapup_sec` int NULL DEFAULT 0,
  `wait_sec` int NULL DEFAULT 0,
  `draft_sec` int NULL DEFAULT 0,
  `selected_option` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `disposition` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `sub_dispositoin` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `channel_type` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `channel_sub_type` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `channel_type_id` int NULL DEFAULT NULL,
  `channel_sub_type_id` int NULL DEFAULT NULL,
  `cro_comments` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL,
  `is_transferred` enum('Yes','No') CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `is_dialed_out` enum('Yes','No') CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT 'No',
  `dial_to_agent` int NULL DEFAULT NULL COMMENT 'extension of agent to be dialed',
  `customer_id` int NULL DEFAULT NULL,
  `customer_account_id` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `customer_name` varchar(80) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `client_id` int NULL DEFAULT NULL,
  `queue` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `skill_id` int NULL DEFAULT NULL,
  `campaing_id` int NULL DEFAULT NULL,
  `social_profile_id` varchar(60) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL COMMENT 'page id in case of facebook',
  `sentiments` varchar(20) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `tags` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `pending_lead_status` varchar(20) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `last_lead_status` varchar(60) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `CSAT` int NULL DEFAULT 0,
  `NPS` int NULL DEFAULT 0,
  `draft_expiry_time` int NULL DEFAULT NULL,
  `draft_expired` int NULL DEFAULT NULL,
  `assigned_time` int NULL DEFAULT NULL,
  `first_response_sla_setting` int NULL DEFAULT NULL,
  `first_response_time` int UNSIGNED NULL DEFAULT NULL,
  `resolution_sla_setting` int NULL DEFAULT NULL,
  `first_response_agent_extension` int NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `idx_lead_id`(`lead_id` ASC) USING BTREE,
  INDEX `idx_queue`(`queue` ASC) USING BTREE,
  INDEX `idx_agent`(`extension` ASC) USING BTREE,
  INDEX `idx_disposition`(`disposition` ASC) USING BTREE,
  INDEX `idx_sub_dispo`(`sub_dispositoin` ASC) USING BTREE,
  INDEX `idx_client`(`client_id` ASC) USING BTREE,
  INDEX `idx_channel`(`channel_type_id` ASC) USING BTREE,
  INDEX `idx_sla_breached`(`sla_breached` ASC) USING BTREE,
  INDEX `idx_profile_id`(`social_profile_id` ASC) USING BTREE,
  INDEX `idx_time_id`(`lead_fetch_time` ASC) USING BTREE,
  INDEX `idx_pending_lead_id`(`pending_lead_id` ASC) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 225995 CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of nonvoice_stats
-- ----------------------------

-- ----------------------------
-- Table structure for permission_role
-- ----------------------------
DROP TABLE IF EXISTS `permission_role`;
CREATE TABLE `permission_role`  (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `role_id` int NOT NULL,
  `permission_id` int NOT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 2716 CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = COMPACT;

-- ----------------------------
-- Records of permission_role
-- ----------------------------
INSERT INTO `permission_role` VALUES (631, 11, 21);
INSERT INTO `permission_role` VALUES (641, 11, 101);
INSERT INTO `permission_role` VALUES (651, 11, 131);
INSERT INTO `permission_role` VALUES (661, 11, 141);
INSERT INTO `permission_role` VALUES (671, 11, 161);
INSERT INTO `permission_role` VALUES (681, 11, 171);
INSERT INTO `permission_role` VALUES (771, 21, 21);
INSERT INTO `permission_role` VALUES (781, 21, 101);
INSERT INTO `permission_role` VALUES (791, 21, 111);
INSERT INTO `permission_role` VALUES (801, 21, 121);
INSERT INTO `permission_role` VALUES (811, 21, 131);
INSERT INTO `permission_role` VALUES (821, 21, 141);
INSERT INTO `permission_role` VALUES (831, 21, 161);
INSERT INTO `permission_role` VALUES (841, 21, 171);
INSERT INTO `permission_role` VALUES (851, 21, 191);
INSERT INTO `permission_role` VALUES (861, 31, 21);
INSERT INTO `permission_role` VALUES (871, 31, 101);
INSERT INTO `permission_role` VALUES (881, 31, 111);
INSERT INTO `permission_role` VALUES (891, 31, 121);
INSERT INTO `permission_role` VALUES (901, 31, 131);
INSERT INTO `permission_role` VALUES (911, 31, 141);
INSERT INTO `permission_role` VALUES (921, 31, 161);
INSERT INTO `permission_role` VALUES (931, 31, 171);
INSERT INTO `permission_role` VALUES (941, 31, 201);
INSERT INTO `permission_role` VALUES (951, 41, 21);
INSERT INTO `permission_role` VALUES (961, 41, 101);
INSERT INTO `permission_role` VALUES (971, 41, 111);
INSERT INTO `permission_role` VALUES (981, 41, 121);
INSERT INTO `permission_role` VALUES (991, 41, 131);
INSERT INTO `permission_role` VALUES (1001, 41, 141);
INSERT INTO `permission_role` VALUES (1011, 41, 161);
INSERT INTO `permission_role` VALUES (1021, 41, 171);
INSERT INTO `permission_role` VALUES (1031, 41, 211);
INSERT INTO `permission_role` VALUES (1041, 51, 21);
INSERT INTO `permission_role` VALUES (1051, 51, 101);
INSERT INTO `permission_role` VALUES (1061, 51, 111);
INSERT INTO `permission_role` VALUES (1071, 51, 121);
INSERT INTO `permission_role` VALUES (1081, 51, 131);
INSERT INTO `permission_role` VALUES (1091, 51, 141);
INSERT INTO `permission_role` VALUES (1101, 51, 161);
INSERT INTO `permission_role` VALUES (1111, 51, 171);
INSERT INTO `permission_role` VALUES (1121, 51, 221);
INSERT INTO `permission_role` VALUES (1131, 61, 0);
INSERT INTO `permission_role` VALUES (1141, 61, 0);
INSERT INTO `permission_role` VALUES (1151, 71, 828);
INSERT INTO `permission_role` VALUES (1161, 81, 0);
INSERT INTO `permission_role` VALUES (1171, 91, 0);
INSERT INTO `permission_role` VALUES (1181, 91, 0);
INSERT INTO `permission_role` VALUES (1191, 101, 0);
INSERT INTO `permission_role` VALUES (1201, 111, 0);
INSERT INTO `permission_role` VALUES (1211, 111, 0);
INSERT INTO `permission_role` VALUES (1221, 121, 0);
INSERT INTO `permission_role` VALUES (1231, 121, 0);
INSERT INTO `permission_role` VALUES (1241, 131, 738);
INSERT INTO `permission_role` VALUES (1251, 141, 0);
INSERT INTO `permission_role` VALUES (1252, 142, 21);
INSERT INTO `permission_role` VALUES (1253, 142, 101);
INSERT INTO `permission_role` VALUES (1254, 142, 121);
INSERT INTO `permission_role` VALUES (1255, 142, 131);
INSERT INTO `permission_role` VALUES (1256, 142, 141);
INSERT INTO `permission_role` VALUES (1257, 142, 161);
INSERT INTO `permission_role` VALUES (1258, 142, 171);
INSERT INTO `permission_role` VALUES (1261, 231, 1);
INSERT INTO `permission_role` VALUES (1271, 151, 21);
INSERT INTO `permission_role` VALUES (1281, 151, 121);
INSERT INTO `permission_role` VALUES (1291, 151, 131);
INSERT INTO `permission_role` VALUES (1721, 161, 21);
INSERT INTO `permission_role` VALUES (1731, 161, 101);
INSERT INTO `permission_role` VALUES (1741, 161, 111);
INSERT INTO `permission_role` VALUES (1751, 161, 121);
INSERT INTO `permission_role` VALUES (1761, 161, 131);
INSERT INTO `permission_role` VALUES (1771, 161, 141);
INSERT INTO `permission_role` VALUES (1781, 161, 161);
INSERT INTO `permission_role` VALUES (1791, 161, 171);
INSERT INTO `permission_role` VALUES (2231, 163, 21);
INSERT INTO `permission_role` VALUES (2233, 163, 101);
INSERT INTO `permission_role` VALUES (2235, 163, 121);
INSERT INTO `permission_role` VALUES (2237, 163, 131);
INSERT INTO `permission_role` VALUES (2239, 163, 141);
INSERT INTO `permission_role` VALUES (2241, 165, 21);
INSERT INTO `permission_role` VALUES (2243, 165, 101);
INSERT INTO `permission_role` VALUES (2245, 165, 141);
INSERT INTO `permission_role` VALUES (2247, 165, 161);
INSERT INTO `permission_role` VALUES (2249, 165, 171);
INSERT INTO `permission_role` VALUES (2251, 165, 181);
INSERT INTO `permission_role` VALUES (2253, 165, 191);
INSERT INTO `permission_role` VALUES (2255, 165, 201);
INSERT INTO `permission_role` VALUES (2257, 165, 211);
INSERT INTO `permission_role` VALUES (2259, 165, 221);
INSERT INTO `permission_role` VALUES (2261, 165, 1547);
INSERT INTO `permission_role` VALUES (2263, 165, 1549);
INSERT INTO `permission_role` VALUES (2265, 165, 1551);
INSERT INTO `permission_role` VALUES (2417, 167, 21);
INSERT INTO `permission_role` VALUES (2419, 167, 101);
INSERT INTO `permission_role` VALUES (2421, 167, 141);
INSERT INTO `permission_role` VALUES (2423, 167, 161);
INSERT INTO `permission_role` VALUES (2425, 167, 171);
INSERT INTO `permission_role` VALUES (2427, 167, 1547);
INSERT INTO `permission_role` VALUES (2429, 167, 1549);
INSERT INTO `permission_role` VALUES (2431, 167, 1551);
INSERT INTO `permission_role` VALUES (2433, 167, 1557);
INSERT INTO `permission_role` VALUES (2435, 167, 1559);
INSERT INTO `permission_role` VALUES (2437, 167, 1561);
INSERT INTO `permission_role` VALUES (2439, 169, 1);
INSERT INTO `permission_role` VALUES (2441, 169, 2);
INSERT INTO `permission_role` VALUES (2443, 169, 3);
INSERT INTO `permission_role` VALUES (2445, 169, 4);
INSERT INTO `permission_role` VALUES (2447, 169, 5);
INSERT INTO `permission_role` VALUES (2449, 169, 6);
INSERT INTO `permission_role` VALUES (2451, 169, 7);
INSERT INTO `permission_role` VALUES (2453, 169, 8);
INSERT INTO `permission_role` VALUES (2455, 169, 9);
INSERT INTO `permission_role` VALUES (2457, 169, 10);
INSERT INTO `permission_role` VALUES (2459, 169, 11);
INSERT INTO `permission_role` VALUES (2461, 169, 12);
INSERT INTO `permission_role` VALUES (2463, 169, 13);
INSERT INTO `permission_role` VALUES (2465, 169, 14);
INSERT INTO `permission_role` VALUES (2467, 169, 15);
INSERT INTO `permission_role` VALUES (2469, 169, 16);
INSERT INTO `permission_role` VALUES (2471, 169, 17);
INSERT INTO `permission_role` VALUES (2473, 169, 18);
INSERT INTO `permission_role` VALUES (2475, 169, 19);
INSERT INTO `permission_role` VALUES (2477, 169, 20);
INSERT INTO `permission_role` VALUES (2479, 169, 21);
INSERT INTO `permission_role` VALUES (2481, 169, 101);
INSERT INTO `permission_role` VALUES (2483, 169, 111);
INSERT INTO `permission_role` VALUES (2485, 169, 121);
INSERT INTO `permission_role` VALUES (2487, 169, 131);
INSERT INTO `permission_role` VALUES (2489, 169, 141);
INSERT INTO `permission_role` VALUES (2491, 169, 161);
INSERT INTO `permission_role` VALUES (2493, 169, 171);
INSERT INTO `permission_role` VALUES (2495, 169, 181);
INSERT INTO `permission_role` VALUES (2497, 169, 191);
INSERT INTO `permission_role` VALUES (2499, 169, 201);
INSERT INTO `permission_role` VALUES (2501, 169, 211);
INSERT INTO `permission_role` VALUES (2503, 169, 221);
INSERT INTO `permission_role` VALUES (2505, 169, 1511);
INSERT INTO `permission_role` VALUES (2507, 169, 1521);
INSERT INTO `permission_role` VALUES (2509, 169, 1533);
INSERT INTO `permission_role` VALUES (2511, 169, 1539);
INSERT INTO `permission_role` VALUES (2513, 169, 1541);
INSERT INTO `permission_role` VALUES (2515, 169, 1543);
INSERT INTO `permission_role` VALUES (2517, 169, 1545);
INSERT INTO `permission_role` VALUES (2519, 169, 1547);
INSERT INTO `permission_role` VALUES (2521, 169, 1549);
INSERT INTO `permission_role` VALUES (2523, 169, 1551);
INSERT INTO `permission_role` VALUES (2525, 169, 1557);
INSERT INTO `permission_role` VALUES (2527, 169, 1559);
INSERT INTO `permission_role` VALUES (2529, 169, 1561);
INSERT INTO `permission_role` VALUES (2611, 2, 21);
INSERT INTO `permission_role` VALUES (2613, 2, 101);
INSERT INTO `permission_role` VALUES (2615, 2, 121);
INSERT INTO `permission_role` VALUES (2617, 2, 131);
INSERT INTO `permission_role` VALUES (2619, 2, 141);
INSERT INTO `permission_role` VALUES (2621, 2, 161);
INSERT INTO `permission_role` VALUES (2623, 2, 1547);
INSERT INTO `permission_role` VALUES (2625, 2, 1549);
INSERT INTO `permission_role` VALUES (2627, 2, 1551);
INSERT INTO `permission_role` VALUES (2629, 2, 1559);
INSERT INTO `permission_role` VALUES (2631, 2, 1561);
INSERT INTO `permission_role` VALUES (2633, 2, 1567);
INSERT INTO `permission_role` VALUES (2635, 1, 2);
INSERT INTO `permission_role` VALUES (2637, 1, 3);
INSERT INTO `permission_role` VALUES (2639, 1, 7);
INSERT INTO `permission_role` VALUES (2641, 1, 18);
INSERT INTO `permission_role` VALUES (2643, 1, 5);
INSERT INTO `permission_role` VALUES (2645, 1, 6);
INSERT INTO `permission_role` VALUES (2647, 1, 17);
INSERT INTO `permission_role` VALUES (2649, 1, 19);
INSERT INTO `permission_role` VALUES (2651, 1, 9);
INSERT INTO `permission_role` VALUES (2653, 1, 10);
INSERT INTO `permission_role` VALUES (2655, 1, 11);
INSERT INTO `permission_role` VALUES (2657, 1, 20);
INSERT INTO `permission_role` VALUES (2659, 1, 13);
INSERT INTO `permission_role` VALUES (2661, 1, 14);
INSERT INTO `permission_role` VALUES (2663, 1, 15);
INSERT INTO `permission_role` VALUES (2665, 1, 16);
INSERT INTO `permission_role` VALUES (2667, 1, 141);
INSERT INTO `permission_role` VALUES (2669, 1, 161);
INSERT INTO `permission_role` VALUES (2671, 1, 1561);
INSERT INTO `permission_role` VALUES (2673, 1, 1567);
INSERT INTO `permission_role` VALUES (2675, 1, 101);
INSERT INTO `permission_role` VALUES (2677, 1, 21);
INSERT INTO `permission_role` VALUES (2679, 1, 121);
INSERT INTO `permission_role` VALUES (2681, 1, 131);
INSERT INTO `permission_role` VALUES (2683, 1, 1547);
INSERT INTO `permission_role` VALUES (2685, 1, 1549);
INSERT INTO `permission_role` VALUES (2687, 1, 1557);
INSERT INTO `permission_role` VALUES (2689, 1, 1521);
INSERT INTO `permission_role` VALUES (2691, 1, 1539);
INSERT INTO `permission_role` VALUES (2693, 1, 1541);
INSERT INTO `permission_role` VALUES (2695, 1, 1543);
INSERT INTO `permission_role` VALUES (2697, 1, 1545);
INSERT INTO `permission_role` VALUES (2699, 1, 1);
INSERT INTO `permission_role` VALUES (2701, 1, 4);
INSERT INTO `permission_role` VALUES (2703, 1, 12);
INSERT INTO `permission_role` VALUES (2705, 1, 1551);
INSERT INTO `permission_role` VALUES (2707, 1, 1559);
INSERT INTO `permission_role` VALUES (2709, 1, 111);
INSERT INTO `permission_role` VALUES (2711, 1, 1511);
INSERT INTO `permission_role` VALUES (2713, 1, 1533);
INSERT INTO `permission_role` VALUES (2715, 1, 8);

-- ----------------------------
-- Table structure for permissions
-- ----------------------------
DROP TABLE IF EXISTS `permissions`;
CREATE TABLE `permissions`  (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
  `parent_id` int NOT NULL DEFAULT 0,
  `super_admin` tinyint(1) NOT NULL DEFAULT 0,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `permissions_title_unique`(`title` ASC) USING BTREE,
  UNIQUE INDEX `permissions_slug_unique`(`slug` ASC) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 1570 CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = COMPACT;

-- ----------------------------
-- Records of permissions
-- ----------------------------
INSERT INTO `permissions` VALUES (1, 'Permission', 'manage_permissions', NULL, 0, 0, NULL, '2017-07-07 06:39:46', '2017-07-07 06:39:46');
INSERT INTO `permissions` VALUES (2, 'Edit Permission', 'edit_permission', 'Edit Permission', 1, 0, NULL, '2017-07-07 06:39:46', '2017-07-07 06:39:46');
INSERT INTO `permissions` VALUES (3, 'Delete Permission', 'delete_permission', 'Delete Permission', 1, 0, NULL, '2017-07-07 06:40:29', '2017-07-07 06:40:29');
INSERT INTO `permissions` VALUES (4, 'Role', 'manage_roles', NULL, 0, 0, NULL, '2017-07-07 06:42:50', '2017-07-07 06:42:50');
INSERT INTO `permissions` VALUES (5, 'Edit Role', 'edit_role', 'Edit Role', 4, 0, NULL, '2017-07-07 06:42:50', '2017-07-07 06:42:50');
INSERT INTO `permissions` VALUES (6, 'Delete Role', 'delete_role', 'Delete Role', 4, 0, NULL, '2017-07-07 06:43:08', '2017-07-07 06:43:08');
INSERT INTO `permissions` VALUES (7, 'Add Permission', 'add_new_permission', 'Add New Permission', 1, 0, NULL, '2017-07-07 07:11:04', '2018-01-16 12:53:52');
INSERT INTO `permissions` VALUES (8, 'Users', 'manage_users', 'Users Module', 0, 0, NULL, NULL, NULL);
INSERT INTO `permissions` VALUES (9, 'Edit User', 'edit_user', 'Edit User', 8, 0, NULL, '2017-07-07 01:43:16', '2017-07-07 01:43:16');
INSERT INTO `permissions` VALUES (10, 'Delete User', 'delete_user', 'Delete User', 8, 0, NULL, '2017-07-07 17:01:07', '2017-07-07 17:01:07');
INSERT INTO `permissions` VALUES (11, 'Add User', 'add_new_user', 'Add New User', 8, 0, NULL, '2017-07-19 09:47:17', '2018-01-16 11:32:51');
INSERT INTO `permissions` VALUES (12, 'Menus', 'manage_menus', 'Menu Management Module', 0, 0, NULL, '2017-07-21 05:01:47', '2017-07-21 05:01:47');
INSERT INTO `permissions` VALUES (13, 'Menu Listing', 'view_menus_list', 'View Menu Listing', 12, 0, NULL, '2017-07-21 05:01:47', '2017-07-21 05:01:47');
INSERT INTO `permissions` VALUES (14, 'Add Menu', 'add_new_menu', 'Add new menu item', 12, 0, NULL, '2017-07-21 05:02:51', '2018-01-17 05:59:11');
INSERT INTO `permissions` VALUES (15, 'Edit Menu', 'edit_menu', 'Edit menu item', 12, 0, NULL, '2017-07-21 05:03:14', '2017-07-21 05:03:14');
INSERT INTO `permissions` VALUES (16, 'Delete Menu', 'delete_menu', 'Delete menu item', 12, 0, NULL, '2017-07-21 05:03:40', '2017-07-21 05:03:40');
INSERT INTO `permissions` VALUES (17, 'Add Role', 'add_new_role', 'Add new role', 4, 0, NULL, '2017-07-21 10:05:04', '2018-01-17 06:08:02');
INSERT INTO `permissions` VALUES (18, 'View Permission List', 'view_permissions_list', 'View permissions listing', 1, 0, NULL, '2017-07-21 10:12:15', '2017-07-21 10:12:15');
INSERT INTO `permissions` VALUES (19, 'View Roles Listing', 'view_roles_list', 'View roles listing', 4, 0, NULL, '2017-07-21 10:12:46', '2017-07-21 10:12:46');
INSERT INTO `permissions` VALUES (20, 'View Users Listing', 'view_users_list', 'View Users Listing', 8, 0, NULL, '2017-07-21 10:12:46', '2017-07-21 10:12:46');
INSERT INTO `permissions` VALUES (21, 'Complaint Listing', 'complaintListing', 'View Complaint Listing', 111, 0, NULL, NULL, NULL);
INSERT INTO `permissions` VALUES (101, 'Dashboard', 'view_dashboard', 'View Dashboard', 0, 0, NULL, NULL, NULL);
INSERT INTO `permissions` VALUES (111, 'Complaint', 'manage_complaints', 'Complaint main menu', 0, 0, NULL, NULL, NULL);
INSERT INTO `permissions` VALUES (121, 'Edit Complaint', 'edit_complaint', 'Editting rights of complaint', 111, 0, NULL, NULL, NULL);
INSERT INTO `permissions` VALUES (131, 'View Complaint', 'view_complaint', 'Viewing rights of complaint', 111, 0, NULL, NULL, NULL);
INSERT INTO `permissions` VALUES (141, 'Report Menu', 'report_menu', 'View Report main menu', 1551, 0, NULL, NULL, NULL);
INSERT INTO `permissions` VALUES (161, 'Lead Report', 'lead_report', 'View lead report', 1551, 0, NULL, NULL, '2021-06-24 18:27:16');
INSERT INTO `permissions` VALUES (171, 'Inquiry Listing', 'inquiry_listing', 'View inquiry listing', 12, 1, NULL, NULL, NULL);
INSERT INTO `permissions` VALUES (181, 'Complaint Category Filter', 'complaint_category _filters', 'To filter out the view of  complaint listing based on category id', 0, 1, NULL, '2019-12-24 13:21:40', '2019-12-24 13:21:40');
INSERT INTO `permissions` VALUES (191, 'Clinical Services', 'clinical_services', 'Clinical Services category filter', 181, 1, NULL, '2019-12-24 13:21:40', '2019-12-24 13:21:40');
INSERT INTO `permissions` VALUES (201, 'Payment Issue', 'payment_issue', 'Payment Issue filters', 181, 1, NULL, '2019-12-24 13:22:15', '2019-12-24 13:22:15');
INSERT INTO `permissions` VALUES (211, 'Mobile App. Issue', 'mobile_app_issue', 'Mobile App. Issue', 181, 1, NULL, '2019-12-24 13:22:36', '2019-12-24 13:22:36');
INSERT INTO `permissions` VALUES (221, 'General Complaint', 'general_complaint', 'General Complaint filter', 181, 1, NULL, '2019-12-24 13:22:57', '2019-12-24 13:22:57');
INSERT INTO `permissions` VALUES (1511, 'Escalation Matrix', 'Escalation Matrix', 'Escalation Matrix', 0, 0, NULL, '2020-09-29 20:59:22', '2020-09-29 20:59:22');
INSERT INTO `permissions` VALUES (1521, 'add_escalation', 'add_escalation', 'add escalation', 1511, 0, NULL, '2020-09-29 20:59:22', '2020-09-29 20:59:22');
INSERT INTO `permissions` VALUES (1533, 'Gazetted Holidays', 'manage_holidays', 'Gazetted Holidays Module', 0, 0, NULL, NULL, NULL);
INSERT INTO `permissions` VALUES (1539, 'Edit Gazetted Holiday', 'edit_hiliday', 'Edit Gazetted Holiday', 1533, 0, NULL, NULL, NULL);
INSERT INTO `permissions` VALUES (1541, 'Delete Gazetted Holiday', 'delete_hiliday', 'Delete Gazetted Holiday', 1533, 0, NULL, NULL, NULL);
INSERT INTO `permissions` VALUES (1543, 'Add Gazetted Holiday', 'add_new_hiliday', 'Add Gazetted Holiday', 1533, 0, NULL, NULL, '2023-08-10 13:07:04');
INSERT INTO `permissions` VALUES (1545, 'View Gazetted Holidays Listing', 'view_holidays_list', 'View Gazetted Holidays Listing', 1533, 0, NULL, NULL, NULL);
INSERT INTO `permissions` VALUES (1547, 'Out-Bound CS Listing', 'ob_cs', 'Out-Bound CS Listing', 111, 0, NULL, '2021-06-17 16:07:04', '2021-06-17 16:07:04');
INSERT INTO `permissions` VALUES (1549, 'OutBound Marketing Listing', 'ob_marketing', 'OutBound Marketing Listing', 111, 0, NULL, '2021-06-17 16:07:43', '2021-06-17 16:07:43');
INSERT INTO `permissions` VALUES (1551, 'Reports', 'view_reports', 'View Reports', 0, 0, NULL, '2021-06-24 18:27:16', '2021-06-24 18:27:16');
INSERT INTO `permissions` VALUES (1557, 'ob_marketingListing', 'ob_marketingListing', 'ob_marketingListing', 111, 0, NULL, '2022-05-27 16:19:27', '2022-05-27 16:19:27');
INSERT INTO `permissions` VALUES (1559, 'Ticket Module', 'ticket_module', 'Ticket', 0, 0, NULL, '2022-05-27 16:27:35', '2022-05-27 16:27:35');
INSERT INTO `permissions` VALUES (1561, 'Ticket', 'ticket', 'ticket', 1559, 0, NULL, '2022-05-27 16:27:35', '2022-05-27 16:27:35');
INSERT INTO `permissions` VALUES (1567, 'create ticket', 'create_ticket', 'create ticket', 1559, 0, NULL, '2022-06-03 15:10:34', '2022-06-03 15:10:34');
INSERT INTO `permissions` VALUES (1569, 'Google Authenticator Secret Reset', 'reset_g2fa', 'To reset Google Authenticator Secret', 8, 0, NULL, NULL, NULL);

-- ----------------------------
-- Table structure for priorities
-- ----------------------------
DROP TABLE IF EXISTS `priorities`;
CREATE TABLE `priorities`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `is_active` enum('Y','N','') CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT 'Y',
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 8 CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = COMPACT;

-- ----------------------------
-- Records of priorities
-- ----------------------------

-- ----------------------------
-- Table structure for region
-- ----------------------------
DROP TABLE IF EXISTS `region`;
CREATE TABLE `region`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `is_active` enum('Y','N') CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT 'Y',
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 5 CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = COMPACT;

-- ----------------------------
-- Records of region
-- ----------------------------

-- ----------------------------
-- Table structure for role_sensitive_escalation
-- ----------------------------
DROP TABLE IF EXISTS `role_sensitive_escalation`;
CREATE TABLE `role_sensitive_escalation`  (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `region` varchar(30) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `region_id` int NULL DEFAULT NULL,
  `user_ids` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 24 CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = COMPACT;

-- ----------------------------
-- Records of role_sensitive_escalation
-- ----------------------------

-- ----------------------------
-- Table structure for role_user
-- ----------------------------
DROP TABLE IF EXISTS `role_user`;
CREATE TABLE `role_user`  (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `role_id` int NOT NULL,
  `user_id` int NOT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 4679 CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = COMPACT;

-- ----------------------------
-- Records of role_user
-- ----------------------------
INSERT INTO `role_user` VALUES (31, 11, 11);
INSERT INTO `role_user` VALUES (381, 2, 21);
INSERT INTO `role_user` VALUES (421, 2, 51);
INSERT INTO `role_user` VALUES (441, 2, 3);
INSERT INTO `role_user` VALUES (445, 2, 73);
INSERT INTO `role_user` VALUES (455, 2, 72);
INSERT INTO `role_user` VALUES (456, 1, 2);
INSERT INTO `role_user` VALUES (470, 1, 76);
INSERT INTO `role_user` VALUES (472, 2, 78);
INSERT INTO `role_user` VALUES (479, 142, 101);
INSERT INTO `role_user` VALUES (482, 142, 108);
INSERT INTO `role_user` VALUES (483, 142, 109);
INSERT INTO `role_user` VALUES (484, 142, 110);
INSERT INTO `role_user` VALUES (489, 142, 88);
INSERT INTO `role_user` VALUES (491, 142, 106);
INSERT INTO `role_user` VALUES (492, 142, 111);
INSERT INTO `role_user` VALUES (493, 142, 112);
INSERT INTO `role_user` VALUES (494, 2, 75);
INSERT INTO `role_user` VALUES (498, 2, 117);
INSERT INTO `role_user` VALUES (506, 2, 119);
INSERT INTO `role_user` VALUES (509, 11, 121);
INSERT INTO `role_user` VALUES (541, 3, 21);
INSERT INTO `role_user` VALUES (591, 4, 51);
INSERT INTO `role_user` VALUES (691, 2, 61);
INSERT INTO `role_user` VALUES (711, 2, 81);
INSERT INTO `role_user` VALUES (721, 2, 91);
INSERT INTO `role_user` VALUES (731, 2, 101);
INSERT INTO `role_user` VALUES (741, 1, 41);
INSERT INTO `role_user` VALUES (743, 2, 41);
INSERT INTO `role_user` VALUES (801, 2, 11);
INSERT INTO `role_user` VALUES (821, 2, 111);
INSERT INTO `role_user` VALUES (831, 2, 121);
INSERT INTO `role_user` VALUES (841, 2, 131);
INSERT INTO `role_user` VALUES (851, 2, 141);
INSERT INTO `role_user` VALUES (861, 2, 151);
INSERT INTO `role_user` VALUES (871, 2, 161);
INSERT INTO `role_user` VALUES (881, 2, 171);
INSERT INTO `role_user` VALUES (891, 2, 181);
INSERT INTO `role_user` VALUES (901, 2, 191);
INSERT INTO `role_user` VALUES (911, 2, 201);
INSERT INTO `role_user` VALUES (921, 2, 211);
INSERT INTO `role_user` VALUES (931, 2, 221);
INSERT INTO `role_user` VALUES (941, 2, 231);
INSERT INTO `role_user` VALUES (951, 2, 241);
INSERT INTO `role_user` VALUES (961, 2, 251);
INSERT INTO `role_user` VALUES (981, 2, 31);
INSERT INTO `role_user` VALUES (983, 2, 253);
INSERT INTO `role_user` VALUES (991, 2, 69);
INSERT INTO `role_user` VALUES (997, 2, 73);
INSERT INTO `role_user` VALUES (999, 2, 75);
INSERT INTO `role_user` VALUES (1009, 2, 77);
INSERT INTO `role_user` VALUES (1128, 2, 176);
INSERT INTO `role_user` VALUES (1136, 2, 184);
INSERT INTO `role_user` VALUES (1150, 2, 92);
INSERT INTO `role_user` VALUES (1158, 2, 106);
INSERT INTO `role_user` VALUES (1160, 2, 108);
INSERT INTO `role_user` VALUES (1162, 2, 114);
INSERT INTO `role_user` VALUES (1174, 2, 126);
INSERT INTO `role_user` VALUES (1176, 2, 128);
INSERT INTO `role_user` VALUES (1178, 2, 130);
INSERT INTO `role_user` VALUES (1218, 2, 210);
INSERT INTO `role_user` VALUES (1234, 2, 226);
INSERT INTO `role_user` VALUES (1242, 2, 234);
INSERT INTO `role_user` VALUES (1258, 2, 250);
INSERT INTO `role_user` VALUES (1294, 2, 286);
INSERT INTO `role_user` VALUES (1314, 2, 306);
INSERT INTO `role_user` VALUES (1382, 2, 374);
INSERT INTO `role_user` VALUES (1404, 2, 96);
INSERT INTO `role_user` VALUES (1408, 2, 104);
INSERT INTO `role_user` VALUES (1422, 163, 394);
INSERT INTO `role_user` VALUES (1424, 163, 396);
INSERT INTO `role_user` VALUES (1430, 163, 392);
INSERT INTO `role_user` VALUES (1432, 2, 392);
INSERT INTO `role_user` VALUES (1442, 163, 402);
INSERT INTO `role_user` VALUES (1448, 163, 388);
INSERT INTO `role_user` VALUES (1450, 2, 388);
INSERT INTO `role_user` VALUES (1452, 2, 406);
INSERT INTO `role_user` VALUES (1461, 2, 17);
INSERT INTO `role_user` VALUES (1463, 2, 407);
INSERT INTO `role_user` VALUES (1501, 2, 200);
INSERT INTO `role_user` VALUES (1531, 165, 419);
INSERT INTO `role_user` VALUES (1633, 2, 138);
INSERT INTO `role_user` VALUES (1669, 2, 164);
INSERT INTO `role_user` VALUES (1675, 2, 433);
INSERT INTO `role_user` VALUES (1797, 1, 435);
INSERT INTO `role_user` VALUES (1807, 1, 409);
INSERT INTO `role_user` VALUES (1815, 1, 415);
INSERT INTO `role_user` VALUES (1817, 1, 413);
INSERT INTO `role_user` VALUES (1823, 1, 437);
INSERT INTO `role_user` VALUES (1831, 2, 188);
INSERT INTO `role_user` VALUES (1837, 1, 423);
INSERT INTO `role_user` VALUES (1881, 2, 429);
INSERT INTO `role_user` VALUES (1883, 2, 445);
INSERT INTO `role_user` VALUES (1899, 2, 160);
INSERT INTO `role_user` VALUES (1913, 2, 236);
INSERT INTO `role_user` VALUES (1917, 2, 202);
INSERT INTO `role_user` VALUES (1925, 2, 216);
INSERT INTO `role_user` VALUES (1935, 2, 206);
INSERT INTO `role_user` VALUES (1937, 2, 220);
INSERT INTO `role_user` VALUES (1939, 2, 212);
INSERT INTO `role_user` VALUES (1967, 2, 308);
INSERT INTO `role_user` VALUES (2033, 2, 332);
INSERT INTO `role_user` VALUES (2039, 2, 338);
INSERT INTO `role_user` VALUES (2045, 2, 344);
INSERT INTO `role_user` VALUES (2053, 2, 214);
INSERT INTO `role_user` VALUES (2059, 2, 276);
INSERT INTO `role_user` VALUES (2077, 2, 360);
INSERT INTO `role_user` VALUES (2089, 2, 368);
INSERT INTO `role_user` VALUES (2095, 2, 370);
INSERT INTO `role_user` VALUES (2105, 2, 380);
INSERT INTO `role_user` VALUES (2107, 2, 382);
INSERT INTO `role_user` VALUES (2109, 2, 240);
INSERT INTO `role_user` VALUES (2111, 2, 246);
INSERT INTO `role_user` VALUES (2147, 2, 427);
INSERT INTO `role_user` VALUES (2149, 1, 439);
INSERT INTO `role_user` VALUES (2151, 1, 79);
INSERT INTO `role_user` VALUES (2153, 1, 411);
INSERT INTO `role_user` VALUES (2155, 1, 441);
INSERT INTO `role_user` VALUES (2159, 1, 455);
INSERT INTO `role_user` VALUES (2167, 167, 457);
INSERT INTO `role_user` VALUES (2179, 167, 425);
INSERT INTO `role_user` VALUES (2185, 1, 463);
INSERT INTO `role_user` VALUES (2191, 1, 459);
INSERT INTO `role_user` VALUES (2193, 1, 469);
INSERT INTO `role_user` VALUES (2195, 1, 471);
INSERT INTO `role_user` VALUES (2197, 1, 473);
INSERT INTO `role_user` VALUES (2199, 1, 475);
INSERT INTO `role_user` VALUES (2203, 1, 479);
INSERT INTO `role_user` VALUES (2207, 1, 483);
INSERT INTO `role_user` VALUES (2215, 1, 487);
INSERT INTO `role_user` VALUES (2227, 163, 398);
INSERT INTO `role_user` VALUES (2255, 2, 362);
INSERT INTO `role_user` VALUES (2265, 2, 326);
INSERT INTO `role_user` VALUES (2273, 167, 421);
INSERT INTO `role_user` VALUES (2281, 2, 80);
INSERT INTO `role_user` VALUES (2283, 2, 84);
INSERT INTO `role_user` VALUES (2285, 2, 86);
INSERT INTO `role_user` VALUES (2293, 2, 328);
INSERT INTO `role_user` VALUES (2297, 2, 298);
INSERT INTO `role_user` VALUES (2303, 2, 272);
INSERT INTO `role_user` VALUES (2305, 2, 280);
INSERT INTO `role_user` VALUES (2318, 167, 490);
INSERT INTO `role_user` VALUES (2438, 2, 504);
INSERT INTO `role_user` VALUES (2442, 2, 508);
INSERT INTO `role_user` VALUES (2454, 2, 512);
INSERT INTO `role_user` VALUES (2460, 2, 518);
INSERT INTO `role_user` VALUES (2462, 2, 520);
INSERT INTO `role_user` VALUES (2466, 2, 524);
INSERT INTO `role_user` VALUES (2468, 2, 526);
INSERT INTO `role_user` VALUES (2472, 2, 530);
INSERT INTO `role_user` VALUES (2474, 2, 532);
INSERT INTO `role_user` VALUES (2476, 2, 534);
INSERT INTO `role_user` VALUES (2478, 2, 536);
INSERT INTO `role_user` VALUES (2484, 2, 540);
INSERT INTO `role_user` VALUES (2486, 2, 542);
INSERT INTO `role_user` VALUES (2488, 2, 544);
INSERT INTO `role_user` VALUES (2490, 2, 546);
INSERT INTO `role_user` VALUES (2494, 2, 550);
INSERT INTO `role_user` VALUES (2496, 2, 552);
INSERT INTO `role_user` VALUES (2498, 2, 554);
INSERT INTO `role_user` VALUES (2500, 2, 556);
INSERT INTO `role_user` VALUES (2502, 2, 558);
INSERT INTO `role_user` VALUES (2504, 2, 560);
INSERT INTO `role_user` VALUES (2506, 2, 562);
INSERT INTO `role_user` VALUES (2508, 2, 564);
INSERT INTO `role_user` VALUES (2512, 2, 568);
INSERT INTO `role_user` VALUES (2514, 2, 570);
INSERT INTO `role_user` VALUES (2518, 2, 574);
INSERT INTO `role_user` VALUES (2520, 2, 576);
INSERT INTO `role_user` VALUES (2547, 1, 578);
INSERT INTO `role_user` VALUES (2573, 2, 364);
INSERT INTO `role_user` VALUES (2627, 1, 593);
INSERT INTO `role_user` VALUES (2671, 2, 599);
INSERT INTO `role_user` VALUES (2679, 2, 601);
INSERT INTO `role_user` VALUES (2695, 2, 603);
INSERT INTO `role_user` VALUES (2699, 2, 366);
INSERT INTO `role_user` VALUES (2735, 2, 316);
INSERT INTO `role_user` VALUES (2873, 163, 71);
INSERT INTO `role_user` VALUES (2897, 2, 238);
INSERT INTO `role_user` VALUES (2913, 2, 296);
INSERT INTO `role_user` VALUES (2925, 1, 609);
INSERT INTO `role_user` VALUES (2931, 2, 174);
INSERT INTO `role_user` VALUES (3027, 2, 358);
INSERT INTO `role_user` VALUES (3037, 2, 142);
INSERT INTO `role_user` VALUES (3067, 2, 268);
INSERT INTO `role_user` VALUES (3069, 2, 264);
INSERT INTO `role_user` VALUES (3099, 2, 270);
INSERT INTO `role_user` VALUES (3151, 2, 336);
INSERT INTO `role_user` VALUES (3159, 2, 252);
INSERT INTO `role_user` VALUES (3161, 2, 443);
INSERT INTO `role_user` VALUES (3167, 2, 615);
INSERT INTO `role_user` VALUES (3171, 2, 258);
INSERT INTO `role_user` VALUES (3183, 2, 146);
INSERT INTO `role_user` VALUES (3229, 2, 156);
INSERT INTO `role_user` VALUES (3231, 2, 262);
INSERT INTO `role_user` VALUES (3233, 2, 122);
INSERT INTO `role_user` VALUES (3253, 2, 282);
INSERT INTO `role_user` VALUES (3255, 2, 324);
INSERT INTO `role_user` VALUES (3263, 2, 591);
INSERT INTO `role_user` VALUES (3265, 2, 314);
INSERT INTO `role_user` VALUES (3279, 2, 290);
INSERT INTO `role_user` VALUES (3285, 2, 350);
INSERT INTO `role_user` VALUES (3289, 2, 266);
INSERT INTO `role_user` VALUES (3297, 2, 320);
INSERT INTO `role_user` VALUES (3303, 2, 400);
INSERT INTO `role_user` VALUES (3311, 2, 248);
INSERT INTO `role_user` VALUES (3315, 2, 627);
INSERT INTO `role_user` VALUES (3319, 2, 621);
INSERT INTO `role_user` VALUES (3323, 1, 629);
INSERT INTO `role_user` VALUES (3333, 2, 228);
INSERT INTO `role_user` VALUES (3335, 2, 346);
INSERT INTO `role_user` VALUES (3339, 165, 631);
INSERT INTO `role_user` VALUES (3343, 2, 318);
INSERT INTO `role_user` VALUES (3347, 2, 196);
INSERT INTO `role_user` VALUES (3371, 2, 386);
INSERT INTO `role_user` VALUES (3373, 1, 635);
INSERT INTO `role_user` VALUES (3377, 2, 180);
INSERT INTO `role_user` VALUES (3397, 2, 354);
INSERT INTO `role_user` VALUES (3401, 2, 134);
INSERT INTO `role_user` VALUES (3405, 2, 186);
INSERT INTO `role_user` VALUES (3413, 2, 168);
INSERT INTO `role_user` VALUES (3427, 1, 605);
INSERT INTO `role_user` VALUES (3429, 163, 605);
INSERT INTO `role_user` VALUES (3431, 1, 641);
INSERT INTO `role_user` VALUES (3447, 2, 611);
INSERT INTO `role_user` VALUES (3457, 2, 334);
INSERT INTO `role_user` VALUES (3459, 2, 148);
INSERT INTO `role_user` VALUES (3461, 2, 643);
INSERT INTO `role_user` VALUES (3463, 2, 645);
INSERT INTO `role_user` VALUES (3465, 2, 647);
INSERT INTO `role_user` VALUES (3467, 2, 649);
INSERT INTO `role_user` VALUES (3469, 2, 651);
INSERT INTO `role_user` VALUES (3471, 2, 653);
INSERT INTO `role_user` VALUES (3473, 2, 655);
INSERT INTO `role_user` VALUES (3475, 2, 657);
INSERT INTO `role_user` VALUES (3477, 2, 659);
INSERT INTO `role_user` VALUES (3479, 2, 661);
INSERT INTO `role_user` VALUES (3481, 2, 663);
INSERT INTO `role_user` VALUES (3485, 2, 667);
INSERT INTO `role_user` VALUES (3487, 2, 669);
INSERT INTO `role_user` VALUES (3489, 2, 671);
INSERT INTO `role_user` VALUES (3493, 2, 675);
INSERT INTO `role_user` VALUES (3495, 2, 677);
INSERT INTO `role_user` VALUES (3497, 2, 679);
INSERT INTO `role_user` VALUES (3501, 2, 683);
INSERT INTO `role_user` VALUES (3503, 2, 685);
INSERT INTO `role_user` VALUES (3505, 2, 687);
INSERT INTO `role_user` VALUES (3507, 2, 689);
INSERT INTO `role_user` VALUES (3509, 2, 691);
INSERT INTO `role_user` VALUES (3511, 2, 693);
INSERT INTO `role_user` VALUES (3513, 2, 695);
INSERT INTO `role_user` VALUES (3515, 2, 697);
INSERT INTO `role_user` VALUES (3517, 2, 699);
INSERT INTO `role_user` VALUES (3519, 2, 701);
INSERT INTO `role_user` VALUES (3521, 2, 703);
INSERT INTO `role_user` VALUES (3523, 2, 705);
INSERT INTO `role_user` VALUES (3525, 2, 707);
INSERT INTO `role_user` VALUES (3527, 2, 709);
INSERT INTO `role_user` VALUES (3529, 2, 711);
INSERT INTO `role_user` VALUES (3531, 2, 713);
INSERT INTO `role_user` VALUES (3533, 2, 715);
INSERT INTO `role_user` VALUES (3537, 2, 719);
INSERT INTO `role_user` VALUES (3539, 2, 721);
INSERT INTO `role_user` VALUES (3541, 2, 723);
INSERT INTO `role_user` VALUES (3581, 167, 733);
INSERT INTO `role_user` VALUES (3583, 165, 733);
INSERT INTO `role_user` VALUES (3585, 1, 587);
INSERT INTO `role_user` VALUES (3599, 2, 232);
INSERT INTO `role_user` VALUES (3617, 2, 743);
INSERT INTO `role_user` VALUES (3641, 2, 767);
INSERT INTO `role_user` VALUES (3645, 2, 771);
INSERT INTO `role_user` VALUES (3703, 1, 829);
INSERT INTO `role_user` VALUES (3705, 1, 589);
INSERT INTO `role_user` VALUES (3709, 2, 90);
INSERT INTO `role_user` VALUES (3711, 2, 625);
INSERT INTO `role_user` VALUES (3715, 2, 348);
INSERT INTO `role_user` VALUES (3717, 2, 112);
INSERT INTO `role_user` VALUES (3719, 2, 288);
INSERT INTO `role_user` VALUES (3721, 2, 330);
INSERT INTO `role_user` VALUES (3743, 2, 140);
INSERT INTO `role_user` VALUES (3755, 1, 607);
INSERT INTO `role_user` VALUES (3757, 2, 833);
INSERT INTO `role_user` VALUES (3759, 2, 384);
INSERT INTO `role_user` VALUES (3809, 2, 639);
INSERT INTO `role_user` VALUES (3811, 2, 528);
INSERT INTO `role_user` VALUES (3815, 2, 837);
INSERT INTO `role_user` VALUES (3817, 2, 522);
INSERT INTO `role_user` VALUES (3819, 2, 516);
INSERT INTO `role_user` VALUES (3821, 2, 510);
INSERT INTO `role_user` VALUES (3823, 2, 514);
INSERT INTO `role_user` VALUES (3825, 2, 502);
INSERT INTO `role_user` VALUES (3827, 2, 506);
INSERT INTO `role_user` VALUES (3829, 2, 572);
INSERT INTO `role_user` VALUES (3837, 2, 566);
INSERT INTO `role_user` VALUES (3851, 2, 637);
INSERT INTO `role_user` VALUES (3875, 1, 633);
INSERT INTO `role_user` VALUES (3877, 163, 633);
INSERT INTO `role_user` VALUES (3879, 2, 376);
INSERT INTO `role_user` VALUES (3883, 2, 132);
INSERT INTO `role_user` VALUES (3887, 2, 88);
INSERT INTO `role_user` VALUES (3889, 2, 158);
INSERT INTO `role_user` VALUES (3894, 2, 304);
INSERT INTO `role_user` VALUES (3896, 2, 224);
INSERT INTO `role_user` VALUES (3902, 2, 840);
INSERT INTO `role_user` VALUES (3906, 2, 844);
INSERT INTO `role_user` VALUES (3916, 2, 284);
INSERT INTO `role_user` VALUES (3925, 2, 842);
INSERT INTO `role_user` VALUES (3933, 2, 619);
INSERT INTO `role_user` VALUES (3939, 2, 94);
INSERT INTO `role_user` VALUES (3957, 2, 853);
INSERT INTO `role_user` VALUES (3963, 1, 404);
INSERT INTO `role_user` VALUES (3965, 163, 404);
INSERT INTO `role_user` VALUES (3967, 1, 855);
INSERT INTO `role_user` VALUES (3969, 163, 855);
INSERT INTO `role_user` VALUES (3973, 2, 851);
INSERT INTO `role_user` VALUES (3985, 2, 378);
INSERT INTO `role_user` VALUES (3995, 2, 356);
INSERT INTO `role_user` VALUES (4007, 2, 861);
INSERT INTO `role_user` VALUES (4011, 167, 835);
INSERT INTO `role_user` VALUES (4019, 2, 300);
INSERT INTO `role_user` VALUES (4023, 2, 152);
INSERT INTO `role_user` VALUES (4025, 2, 489);
INSERT INTO `role_user` VALUES (4029, 2, 859);
INSERT INTO `role_user` VALUES (4031, 2, 322);
INSERT INTO `role_user` VALUES (4035, 2, 372);
INSERT INTO `role_user` VALUES (4043, 2, 302);
INSERT INTO `role_user` VALUES (4045, 2, 761);
INSERT INTO `role_user` VALUES (4047, 2, 737);
INSERT INTO `role_user` VALUES (4049, 2, 739);
INSERT INTO `role_user` VALUES (4051, 2, 741);
INSERT INTO `role_user` VALUES (4053, 2, 749);
INSERT INTO `role_user` VALUES (4057, 2, 745);
INSERT INTO `role_user` VALUES (4059, 2, 757);
INSERT INTO `role_user` VALUES (4061, 2, 831);
INSERT INTO `role_user` VALUES (4063, 2, 751);
INSERT INTO `role_user` VALUES (4065, 1, 500);
INSERT INTO `role_user` VALUES (4067, 2, 753);
INSERT INTO `role_user` VALUES (4069, 1, 498);
INSERT INTO `role_user` VALUES (4071, 2, 755);
INSERT INTO `role_user` VALUES (4073, 1, 494);
INSERT INTO `role_user` VALUES (4075, 2, 759);
INSERT INTO `role_user` VALUES (4077, 2, 763);
INSERT INTO `role_user` VALUES (4079, 2, 765);
INSERT INTO `role_user` VALUES (4081, 1, 496);
INSERT INTO `role_user` VALUES (4083, 2, 747);
INSERT INTO `role_user` VALUES (4085, 2, 769);
INSERT INTO `role_user` VALUES (4087, 2, 735);
INSERT INTO `role_user` VALUES (4089, 1, 492);
INSERT INTO `role_user` VALUES (4091, 2, 773);
INSERT INTO `role_user` VALUES (4093, 2, 775);
INSERT INTO `role_user` VALUES (4095, 2, 777);
INSERT INTO `role_user` VALUES (4097, 2, 839);
INSERT INTO `role_user` VALUES (4099, 2, 779);
INSERT INTO `role_user` VALUES (4101, 2, 781);
INSERT INTO `role_user` VALUES (4105, 2, 785);
INSERT INTO `role_user` VALUES (4107, 2, 787);
INSERT INTO `role_user` VALUES (4109, 2, 789);
INSERT INTO `role_user` VALUES (4111, 2, 791);
INSERT INTO `role_user` VALUES (4113, 2, 793);
INSERT INTO `role_user` VALUES (4115, 2, 795);
INSERT INTO `role_user` VALUES (4117, 1, 481);
INSERT INTO `role_user` VALUES (4119, 2, 797);
INSERT INTO `role_user` VALUES (4121, 2, 799);
INSERT INTO `role_user` VALUES (4123, 2, 801);
INSERT INTO `role_user` VALUES (4125, 2, 803);
INSERT INTO `role_user` VALUES (4127, 2, 805);
INSERT INTO `role_user` VALUES (4129, 2, 807);
INSERT INTO `role_user` VALUES (4131, 2, 809);
INSERT INTO `role_user` VALUES (4133, 2, 811);
INSERT INTO `role_user` VALUES (4135, 2, 813);
INSERT INTO `role_user` VALUES (4137, 2, 815);
INSERT INTO `role_user` VALUES (4139, 2, 817);
INSERT INTO `role_user` VALUES (4141, 2, 819);
INSERT INTO `role_user` VALUES (4143, 2, 821);
INSERT INTO `role_user` VALUES (4145, 2, 823);
INSERT INTO `role_user` VALUES (4147, 1, 477);
INSERT INTO `role_user` VALUES (4149, 2, 825);
INSERT INTO `role_user` VALUES (4153, 2, 827);
INSERT INTO `role_user` VALUES (4159, 2, 623);
INSERT INTO `role_user` VALUES (4165, 2, 254);
INSERT INTO `role_user` VALUES (4171, 167, 863);
INSERT INTO `role_user` VALUES (4173, 2, 256);
INSERT INTO `role_user` VALUES (4175, 2, 190);
INSERT INTO `role_user` VALUES (4179, 2, 208);
INSERT INTO `role_user` VALUES (4195, 1, 867);
INSERT INTO `role_user` VALUES (4197, 163, 867);
INSERT INTO `role_user` VALUES (4207, 2, 873);
INSERT INTO `role_user` VALUES (4209, 2, 875);
INSERT INTO `role_user` VALUES (4215, 2, 881);
INSERT INTO `role_user` VALUES (4217, 2, 883);
INSERT INTO `role_user` VALUES (4219, 2, 681);
INSERT INTO `role_user` VALUES (4229, 2, 110);
INSERT INTO `role_user` VALUES (4231, 2, 352);
INSERT INTO `role_user` VALUES (4243, 2, 274);
INSERT INTO `role_user` VALUES (4245, 2, 198);
INSERT INTO `role_user` VALUES (4247, 1, 857);
INSERT INTO `role_user` VALUES (4249, 163, 857);
INSERT INTO `role_user` VALUES (4251, 2, 885);
INSERT INTO `role_user` VALUES (4253, 2, 887);
INSERT INTO `role_user` VALUES (4255, 2, 451);
INSERT INTO `role_user` VALUES (4257, 2, 731);
INSERT INTO `role_user` VALUES (4259, 2, 717);
INSERT INTO `role_user` VALUES (4263, 2, 665);
INSERT INTO `role_user` VALUES (4265, 2, 725);
INSERT INTO `role_user` VALUES (4267, 2, 729);
INSERT INTO `role_user` VALUES (4269, 2, 727);
INSERT INTO `role_user` VALUES (4271, 2, 673);
INSERT INTO `role_user` VALUES (4273, 1, 849);
INSERT INTO `role_user` VALUES (4275, 163, 849);
INSERT INTO `role_user` VALUES (4281, 2, 390);
INSERT INTO `role_user` VALUES (4293, 2, 244);
INSERT INTO `role_user` VALUES (4295, 2, 182);
INSERT INTO `role_user` VALUES (4301, 1, 417);
INSERT INTO `role_user` VALUES (4303, 163, 417);
INSERT INTO `role_user` VALUES (4305, 2, 893);
INSERT INTO `role_user` VALUES (4309, 1, 585);
INSERT INTO `role_user` VALUES (4311, 1, 895);
INSERT INTO `role_user` VALUES (4313, 2, 583);
INSERT INTO `role_user` VALUES (4319, 2, 889);
INSERT INTO `role_user` VALUES (4321, 2, 897);
INSERT INTO `role_user` VALUES (4323, 2, 899);
INSERT INTO `role_user` VALUES (4327, 2, 124);
INSERT INTO `role_user` VALUES (4335, 2, 98);
INSERT INTO `role_user` VALUES (4339, 1, 901);
INSERT INTO `role_user` VALUES (4343, 2, 166);
INSERT INTO `role_user` VALUES (4345, 2, 218);
INSERT INTO `role_user` VALUES (4347, 1, 903);
INSERT INTO `role_user` VALUES (4351, 2, 905);
INSERT INTO `role_user` VALUES (4355, 1, 595);
INSERT INTO `role_user` VALUES (4357, 1, 865);
INSERT INTO `role_user` VALUES (4367, 1, 1);
INSERT INTO `role_user` VALUES (4369, 2, 907);
INSERT INTO `role_user` VALUES (4371, 2, 120);
INSERT INTO `role_user` VALUES (4375, 2, 292);
INSERT INTO `role_user` VALUES (4377, 2, 310);
INSERT INTO `role_user` VALUES (4379, 2, 100);
INSERT INTO `role_user` VALUES (4383, 2, 911);
INSERT INTO `role_user` VALUES (4385, 2, 913);
INSERT INTO `role_user` VALUES (4389, 2, 783);
INSERT INTO `role_user` VALUES (4391, 2, 242);
INSERT INTO `role_user` VALUES (4395, 2, 230);
INSERT INTO `role_user` VALUES (4405, 2, 178);
INSERT INTO `role_user` VALUES (4407, 1, 461);
INSERT INTO `role_user` VALUES (4409, 1, 597);
INSERT INTO `role_user` VALUES (4413, 1, 467);
INSERT INTO `role_user` VALUES (4415, 2, 915);
INSERT INTO `role_user` VALUES (4417, 1, 465);
INSERT INTO `role_user` VALUES (4421, 2, 118);
INSERT INTO `role_user` VALUES (4425, 2, 613);
INSERT INTO `role_user` VALUES (4431, 2, 222);
INSERT INTO `role_user` VALUES (4435, 2, 617);
INSERT INTO `role_user` VALUES (4438, 2, 312);
INSERT INTO `role_user` VALUES (4452, 2, 879);
INSERT INTO `role_user` VALUES (4456, 1, 909);
INSERT INTO `role_user` VALUES (4470, 1, 845);
INSERT INTO `role_user` VALUES (4472, 167, 871);
INSERT INTO `role_user` VALUES (4474, 163, 871);
INSERT INTO `role_user` VALUES (4478, 2, 877);
INSERT INTO `role_user` VALUES (4480, 2, 869);
INSERT INTO `role_user` VALUES (4482, 2, 916);
INSERT INTO `role_user` VALUES (4484, 2, 918);
INSERT INTO `role_user` VALUES (4488, 2, 278);
INSERT INTO `role_user` VALUES (4492, 1, 920);
INSERT INTO `role_user` VALUES (4505, 2, 453);
INSERT INTO `role_user` VALUES (4507, 2, 449);
INSERT INTO `role_user` VALUES (4513, 2, 923);
INSERT INTO `role_user` VALUES (4515, 2, 204);
INSERT INTO `role_user` VALUES (4517, 2, 925);
INSERT INTO `role_user` VALUES (4520, 1, 926);
INSERT INTO `role_user` VALUES (4521, 2, 927);
INSERT INTO `role_user` VALUES (4527, 2, 340);
INSERT INTO `role_user` VALUES (4536, 1, 847);
INSERT INTO `role_user` VALUES (4540, 2, 930);
INSERT INTO `role_user` VALUES (4542, 2, 294);
INSERT INTO `role_user` VALUES (4544, 2, 342);
INSERT INTO `role_user` VALUES (4546, 2, 932);
INSERT INTO `role_user` VALUES (4548, 2, 447);
INSERT INTO `role_user` VALUES (4554, 2, 170);
INSERT INTO `role_user` VALUES (4558, 1, 928);
INSERT INTO `role_user` VALUES (4562, 2, 934);
INSERT INTO `role_user` VALUES (4564, 2, 936);
INSERT INTO `role_user` VALUES (4566, 2, 938);
INSERT INTO `role_user` VALUES (4574, 1, 891);
INSERT INTO `role_user` VALUES (4576, 163, 891);
INSERT INTO `role_user` VALUES (4578, 2, 940);
INSERT INTO `role_user` VALUES (4580, 2, 144);
INSERT INTO `role_user` VALUES (4582, 1, 942);
INSERT INTO `role_user` VALUES (4584, 2, 136);
INSERT INTO `role_user` VALUES (4586, 2, 944);
INSERT INTO `role_user` VALUES (4588, 2, 946);
INSERT INTO `role_user` VALUES (4590, 2, 154);
INSERT INTO `role_user` VALUES (4592, 2, 948);
INSERT INTO `role_user` VALUES (4600, 2, 192);
INSERT INTO `role_user` VALUES (4602, 1, 952);
INSERT INTO `role_user` VALUES (4608, 2, 954);
INSERT INTO `role_user` VALUES (4610, 2, 548);
INSERT INTO `role_user` VALUES (4612, 2, 956);
INSERT INTO `role_user` VALUES (4614, 2, 538);
INSERT INTO `role_user` VALUES (4616, 2, 958);
INSERT INTO `role_user` VALUES (4624, 2, 260);
INSERT INTO `role_user` VALUES (4626, 2, 960);
INSERT INTO `role_user` VALUES (4628, 2, 194);
INSERT INTO `role_user` VALUES (4630, 1, 485);
INSERT INTO `role_user` VALUES (4632, 163, 485);
INSERT INTO `role_user` VALUES (4634, 2, 962);
INSERT INTO `role_user` VALUES (4636, 2, 964);
INSERT INTO `role_user` VALUES (4638, 2, 966);
INSERT INTO `role_user` VALUES (4640, 2, 150);
INSERT INTO `role_user` VALUES (4642, 2, 968);
INSERT INTO `role_user` VALUES (4644, 1, 950);
INSERT INTO `role_user` VALUES (4646, 1, 921);
INSERT INTO `role_user` VALUES (4650, 2, 431);
INSERT INTO `role_user` VALUES (4654, 2, 82);
INSERT INTO `role_user` VALUES (4656, 2, 172);
INSERT INTO `role_user` VALUES (4660, 2, 116);
INSERT INTO `role_user` VALUES (4662, 2, 102);
INSERT INTO `role_user` VALUES (4664, 1, 580);
INSERT INTO `role_user` VALUES (4666, 163, 580);
INSERT INTO `role_user` VALUES (4668, 1, 582);
INSERT INTO `role_user` VALUES (4670, 163, 582);
INSERT INTO `role_user` VALUES (4672, 2, 162);
INSERT INTO `role_user` VALUES (4676, 1, 970);
INSERT INTO `role_user` VALUES (4678, 163, 970);

-- ----------------------------
-- Table structure for roles
-- ----------------------------
DROP TABLE IF EXISTS `roles`;
CREATE TABLE `roles`  (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
  `super_admin` tinyint(1) NOT NULL DEFAULT 0,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `roles_title_unique`(`title` ASC) USING BTREE,
  UNIQUE INDEX `roles_slug_unique`(`slug` ASC) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 181 CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = COMPACT;

-- ----------------------------
-- Records of roles
-- ----------------------------
INSERT INTO `roles` VALUES (1, 'Admin', 'admin', 'Administrator', 0, NULL, '2017-07-07 17:52:42', '2023-08-10 13:06:49');
INSERT INTO `roles` VALUES (2, 'Supervisor', 'supervisor', 'view dashbaord/complaint/inquiry/lead report and can update complaints', 0, NULL, '2018-12-04 17:13:39', '2022-06-07 14:43:47');
INSERT INTO `roles` VALUES (3, 'User', 'user', 'view dashboard/complaint/inquiry/ lead report and can only view complaint detail.', 0, '2021-06-04 15:38:04', '2019-12-20 15:29:14', '2021-06-04 15:38:04');
INSERT INTO `roles` VALUES (4, 'Auditor', 'auditor', 'Auditor', 1, '2021-06-04 15:37:54', '2020-06-19 18:36:37', '2021-06-04 15:37:54');
INSERT INTO `roles` VALUES (151, 'Test Role', 'test', 'Test Role', 0, '2021-06-04 15:38:00', '2020-09-29 20:49:06', '2021-06-04 15:38:00');
INSERT INTO `roles` VALUES (161, 'Jomo Admin', 'jomo_admin', 'Jomo Admin', 0, '2021-06-03 16:52:53', '2020-12-18 15:16:32', '2021-06-03 16:52:53');
INSERT INTO `roles` VALUES (163, 'Sensitive', 'sensitive', 'Sensitive user for &quot;Sensitive&quot;  Priority of Tickets.', 0, NULL, '2021-06-07 16:56:48', '2021-06-30 16:31:23');
INSERT INTO `roles` VALUES (165, 'View-Only', 'View-only', 'View-Only', 0, NULL, '2022-03-02 13:33:14', '2022-03-02 13:33:14');
INSERT INTO `roles` VALUES (167, 'Read-only', 'Read-only', 'can only view the dashboard &amp; reports but cannot\r\nchange/edit the ticket status.', 0, NULL, '2022-05-27 12:02:24', '2022-05-27 16:27:56');
INSERT INTO `roles` VALUES (169, 'Super Admin', 'super_admin', 'Super Admin', 0, '2022-05-30 12:32:43', '2022-05-30 12:31:29', '2022-05-30 12:32:43');
INSERT INTO `roles` VALUES (170, '', '', NULL, 0, '2020-09-29 20:49:18', NULL, '2020-09-29 20:49:18');

-- ----------------------------
-- Table structure for send_emails
-- ----------------------------
DROP TABLE IF EXISTS `send_emails`;
CREATE TABLE `send_emails`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `time_id` int NULL DEFAULT 0,
  `type` varchar(30) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL DEFAULT NULL,
  `type_id` int NULL DEFAULT NULL,
  `to` text CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL,
  `cc` text CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL,
  `from` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL DEFAULT NULL,
  `subject` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL DEFAULT NULL,
  `message` longtext CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL,
  `attachment_type` enum('string','file') CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL DEFAULT 'string',
  `attachment_str` longtext CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL,
  `attachment_filename` varchar(250) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL DEFAULT NULL,
  `attachment_type2` enum('string','file') CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL DEFAULT 'string',
  `attachment_str2` longtext CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL,
  `attachment_filename2` varchar(250) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL DEFAULT NULL,
  `sent_at` int NULL DEFAULT 0,
  `is_sent` tinyint NULL DEFAULT 0,
  `attempt` tinyint NULL DEFAULT 0,
  `error` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL DEFAULT NULL,
  `is_test` tinyint NULL DEFAULT 0,
  `priority` tinyint NULL DEFAULT 0,
  `time_in_sec` tinyint NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `idx_is_sent`(`is_sent` ASC) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 132925 CHARACTER SET = utf8mb3 COLLATE = utf8mb3_general_ci ROW_FORMAT = COMPACT;

-- ----------------------------
-- Records of send_emails
-- ----------------------------

-- ----------------------------
-- Table structure for sessions
-- ----------------------------
DROP TABLE IF EXISTS `sessions`;
CREATE TABLE `sessions`  (
  `id` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `user_id` int UNSIGNED NULL DEFAULT NULL,
  `ip_address` varchar(45) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `user_agent` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL,
  `payload` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL,
  `last_activity` int NULL DEFAULT NULL,
  UNIQUE INDEX `id_UNIQUE`(`id` ASC) USING BTREE,
  INDEX `idx_id`(`id` ASC) USING BTREE,
  INDEX `idx_user_id`(`user_id` ASC) USING BTREE,
  INDEX `idx_last_activity`(`last_activity` ASC) USING BTREE
) ENGINE = InnoDB CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = COMPACT;

-- ----------------------------
-- Records of sessions
-- ----------------------------
INSERT INTO `sessions` VALUES ('ouXFGAZn0WM0MlOgXeyBtNoxnXk9PP0l68HiV85O', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoieHZBR3MwclQwZkNuTDFzV01GVDZ4WmJ0OGcwM1I3MzdIZDNHSGhZbyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NTE6Imh0dHA6Ly9sb2NhbGhvc3QvY2xpbmljLW1hbmFnZW1lbnQvcHVibGljL2Rhc2hib2FyZCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czo1MToiaHR0cDovL2xvY2FsaG9zdC9jbGluaWMtbWFuYWdlbWVudC9wdWJsaWMvZGFzaGJvYXJkIjt9fQ==', 1764250282);

-- ----------------------------
-- Table structure for sms_messages
-- ----------------------------
DROP TABLE IF EXISTS `sms_messages`;
CREATE TABLE `sms_messages`  (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `created_at` int UNSIGNED NULL DEFAULT NULL,
  `updated_at` int UNSIGNED NULL DEFAULT NULL,
  `skill_name` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `social_datetime` int UNSIGNED NULL DEFAULT NULL,
  `phone_no` varchar(30) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `agent` mediumint NULL DEFAULT NULL,
  `message_mask` varchar(60) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `short_code` mediumint NULL DEFAULT NULL,
  `prefix` varchar(10) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `short_code_prefix` varchar(20) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL COMMENT 'short code and prefix with delimiter _',
  `msg_text` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL,
  `is_read` tinyint NULL DEFAULT 0,
  `lead_id` bigint NULL DEFAULT NULL,
  `extension` int UNSIGNED NULL DEFAULT NULL,
  `is_owner` tinyint UNSIGNED NULL DEFAULT 0,
  `read_time` int UNSIGNED NULL DEFAULT 0,
  `reaction` varchar(40) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `reaction_user_id` int UNSIGNED NULL DEFAULT NULL,
  `internal_tags` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL,
  `internal_sentiment` varchar(16) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `response_text` varchar(25) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `status` varchar(20) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT 'NEW',
  `agent_name` varchar(20) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `operator_id` varchar(15) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `transaction_id` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `received_sms_core_id` bigint UNSIGNED NULL DEFAULT NULL,
  `type` varchar(20) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT 'initial',
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = COMPACT;

-- ----------------------------
-- Records of sms_messages
-- ----------------------------

-- ----------------------------
-- Table structure for social_leads_check
-- ----------------------------
DROP TABLE IF EXISTS `social_leads_check`;
CREATE TABLE `social_leads_check`  (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `lead_id` bigint UNSIGNED NULL DEFAULT NULL,
  `time_id` int NULL DEFAULT NULL,
  `fb_social_id` varchar(60) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `update_time` int NULL DEFAULT NULL,
  `page_id` varchar(60) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `social_type` varchar(60) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `idx_social_id`(`fb_social_id` ASC) USING BTREE,
  INDEX `idx_update_time`(`update_time` ASC) USING BTREE,
  INDEX `idx_page_id`(`page_id` ASC) USING BTREE
) ENGINE = InnoDB CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = COMPACT;

-- ----------------------------
-- Records of social_leads_check
-- ----------------------------

-- ----------------------------
-- Table structure for statuses
-- ----------------------------
DROP TABLE IF EXISTS `statuses`;
CREATE TABLE `statuses`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `active` enum('Y','N') CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT 'Y',
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 8 CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = COMPACT;

-- ----------------------------
-- Records of statuses
-- ----------------------------

-- ----------------------------
-- Table structure for sub_categories
-- ----------------------------
DROP TABLE IF EXISTS `sub_categories`;
CREATE TABLE `sub_categories`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `category_id` int NULL DEFAULT NULL,
  `active` enum('Y','N') CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT 'Y',
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 517 CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of sub_categories
-- ----------------------------

-- ----------------------------
-- Table structure for tat_cron_time
-- ----------------------------
DROP TABLE IF EXISTS `tat_cron_time`;
CREATE TABLE `tat_cron_time`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `server_ip` varchar(15) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT '',
  `last_execution_time` int NULL DEFAULT 0,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 2 CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = COMPACT;

-- ----------------------------
-- Records of tat_cron_time
-- ----------------------------

-- ----------------------------
-- Table structure for ticket_notes
-- ----------------------------
DROP TABLE IF EXISTS `ticket_notes`;
CREATE TABLE `ticket_notes`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `ticket_id` int NULL DEFAULT NULL,
  `note` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL,
  `ticket_status` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `ticket_type` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `created_by` int NULL DEFAULT NULL,
  `created_by_name` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `created_at` int NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 91023 CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = COMPACT;

-- ----------------------------
-- Records of ticket_notes
-- ----------------------------

-- ----------------------------
-- Table structure for ticket_type
-- ----------------------------
DROP TABLE IF EXISTS `ticket_type`;
CREATE TABLE `ticket_type`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `short_name` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `is_active` enum('Y','N') CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT 'Y',
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 4 CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = COMPACT;

-- ----------------------------
-- Records of ticket_type
-- ----------------------------

-- ----------------------------
-- Table structure for tw_attachment
-- ----------------------------
DROP TABLE IF EXISTS `tw_attachment`;
CREATE TABLE `tw_attachment`  (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `social_type` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `page_id` varchar(60) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `parent_id` bigint UNSIGNED NULL DEFAULT NULL,
  `social_id` varchar(60) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `attachment_url` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL,
  `video_img_source` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL,
  `download_path` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `file_name` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `attachment_type` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `is_downloaded` tinyint(1) NULL DEFAULT 0,
  `client_id` int NULL DEFAULT NULL,
  `download_logs` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `download_time` int NULL DEFAULT NULL,
  `is_processed` tinyint NULL DEFAULT 0,
  `lead_id` bigint UNSIGNED NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `idx_page_id`(`page_id` ASC) USING BTREE,
  INDEX `idx_resource_id`(`social_id` ASC) USING BTREE,
  INDEX `idx_lead_id`(`lead_id` ASC) USING BTREE
) ENGINE = InnoDB CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of tw_attachment
-- ----------------------------

-- ----------------------------
-- Table structure for tw_chat
-- ----------------------------
DROP TABLE IF EXISTS `tw_chat`;
CREATE TABLE `tw_chat`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `page_owner_id` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `page_id` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `page_username` varchar(60) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `msg_id` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `social_from_id` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `social_from_name` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `social_from_username` varchar(60) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `social_to_id` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `social_to_name` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `social_to_username` varchar(60) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `message_text` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL,
  `social_datetime` int UNSIGNED NULL DEFAULT NULL,
  `from_profile_pic` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL,
  `is_from_verified` tinyint UNSIGNED NULL DEFAULT NULL,
  `ccm_page_id` int UNSIGNED NULL DEFAULT NULL,
  `created_at` int UNSIGNED NULL DEFAULT NULL,
  `updated_at` int UNSIGNED NULL DEFAULT NULL,
  `lead_id` bigint UNSIGNED NULL DEFAULT 0,
  `is_read` tinyint UNSIGNED NULL DEFAULT 0,
  `extension` int UNSIGNED NULL DEFAULT NULL,
  `is_owner` tinyint UNSIGNED NULL DEFAULT 0,
  `read_time` int NULL DEFAULT 0,
  `reaction` varchar(40) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `reaction_user_id` int UNSIGNED NULL DEFAULT NULL,
  `is_attachment` tinyint NULL DEFAULT 0,
  `internal_tags` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL,
  `internal_sentiment` varchar(16) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `response_text` varchar(25) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `status` varchar(20) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT 'NEW',
  `agent_name` varchar(20) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `scrm_comment_id` bigint UNSIGNED NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `idx_page_id`(`page_id` ASC) USING BTREE,
  INDEX `idx_lead_id`(`lead_id` ASC) USING BTREE,
  INDEX `idx_is_read`(`is_read` ASC) USING BTREE
) ENGINE = InnoDB CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = COMPACT;

-- ----------------------------
-- Records of tw_chat
-- ----------------------------

-- ----------------------------
-- Table structure for tw_comments
-- ----------------------------
DROP TABLE IF EXISTS `tw_comments`;
CREATE TABLE `tw_comments`  (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `created_at` int UNSIGNED NULL DEFAULT NULL,
  `updated_at` int UNSIGNED NULL DEFAULT NULL,
  `skill_name` varchar(40) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `social_datetime` int UNSIGNED NULL DEFAULT NULL,
  `type` varchar(20) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL COMMENT 'comment/comment-reply/message/message-reply',
  `page_id` varchar(60) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `page_username` varchar(60) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `post_id` varchar(60) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `comment_id` varchar(60) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL COMMENT 'unique social id from social media',
  `comment_parent_id` varchar(60) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `social_body` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL COMMENT 'contents/text',
  `is_attachment` tinyint UNSIGNED NULL DEFAULT 0,
  `social_attachment_url` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL,
  `ccm_attachment_url` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL,
  `social_from_id` bigint NULL DEFAULT NULL,
  `social_from_name` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `social_from_username` varchar(60) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `social_to_username` varchar(60) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `is_owner` tinyint UNSIGNED NULL DEFAULT NULL COMMENT 'entity is by admin/user etc.',
  `no_of_interactions` int UNSIGNED NULL DEFAULT 0,
  `no_of_likes` int UNSIGNED NULL DEFAULT NULL COMMENT 'count of likes',
  `no_of_shares` int NULL DEFAULT 0,
  `last_agent` int NULL DEFAULT 0,
  `agent_name` varchar(20) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `lead_id` bigint UNSIGNED NULL DEFAULT 0,
  `status` varchar(20) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT 'NEW',
  `is_lead_parsed` tinyint UNSIGNED NULL DEFAULT NULL,
  `permalink_url` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `internal_tags` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL,
  `social_tags` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL,
  `internal_sentiment` varchar(16) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `response_text` varchar(25) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `is_mention` tinyint NULL DEFAULT 0,
  `is_retweet` tinyint NULL DEFAULT 0,
  `scrm_comment_id` bigint UNSIGNED NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `idx_create_at`(`created_at` ASC) USING BTREE,
  INDEX `idx_updated_at`(`updated_at` ASC) USING BTREE,
  INDEX `idx_lead_id`(`lead_id` ASC) USING BTREE,
  INDEX `idx_social_id`(`comment_id` ASC) USING BTREE,
  INDEX `idx_parent_id`(`post_id` ASC) USING BTREE
) ENGINE = InnoDB CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = COMPACT;

-- ----------------------------
-- Records of tw_comments
-- ----------------------------

-- ----------------------------
-- Table structure for tw_posts
-- ----------------------------
DROP TABLE IF EXISTS `tw_posts`;
CREATE TABLE `tw_posts`  (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `created_at` int UNSIGNED NULL DEFAULT NULL,
  `updated_at` int UNSIGNED NULL DEFAULT NULL,
  `ccm_campaign_id` int UNSIGNED NULL DEFAULT NULL,
  `skill_name` varchar(40) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `social_datetime` int UNSIGNED NULL DEFAULT NULL,
  `page_id` varchar(60) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `page_username` varchar(60) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `post_id` varchar(60) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL COMMENT 'unique social id from social media',
  `social_body` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL COMMENT 'contents/text',
  `is_attachment` tinyint UNSIGNED NULL DEFAULT NULL,
  `social_attachment_url` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL,
  `ccm_attachment_url` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL,
  `social_from_id` bigint NULL DEFAULT NULL,
  `social_from_name` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `social_from_username` varchar(60) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `social_to_username` varchar(60) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `is_owner` tinyint UNSIGNED NULL DEFAULT NULL COMMENT 'entity is by admin/user etc.',
  `no_of_interactions` int UNSIGNED NULL DEFAULT NULL,
  `no_of_likes` int UNSIGNED NULL DEFAULT NULL COMMENT 'count of likes',
  `no_of_shares` int NULL DEFAULT NULL,
  `last_agent` int NULL DEFAULT NULL,
  `lead_id` bigint UNSIGNED NULL DEFAULT 0,
  `status` varchar(20) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT 'NEW',
  `permalink_url` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `internal_tags` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL,
  `social_tags` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL,
  `internal_sentiment` varchar(16) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `response_text` varchar(25) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `type` varchar(10) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT 'post',
  `is_mention` tinyint NULL DEFAULT 0,
  `is_retweet` tinyint NULL DEFAULT 0,
  `scrm_comment_id` bigint UNSIGNED NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `idx_create_at`(`created_at` ASC) USING BTREE,
  INDEX `idx_updated_at`(`updated_at` ASC) USING BTREE,
  INDEX `idx_lead_id`(`lead_id` ASC) USING BTREE,
  INDEX `idx_social_id`(`post_id` ASC) USING BTREE,
  INDEX `idx_parent_id`(`page_id` ASC) USING BTREE
) ENGINE = InnoDB CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = COMPACT;

-- ----------------------------
-- Records of tw_posts
-- ----------------------------

-- ----------------------------
-- Table structure for user_assignment
-- ----------------------------
DROP TABLE IF EXISTS `user_assignment`;
CREATE TABLE `user_assignment`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `reasons_id` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `sub_reasons_id` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `escalation_level` int NOT NULL,
  `created_by` int NULL DEFAULT NULL,
  `created_at` int NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 22 CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = COMPACT;

-- ----------------------------
-- Records of user_assignment
-- ----------------------------

-- ----------------------------
-- Table structure for users
-- ----------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL,
  `full_name` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL DEFAULT NULL,
  `email` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL DEFAULT NULL,
  `user_type` varchar(20) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL DEFAULT NULL,
  `active` enum('Y','N') CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL DEFAULT 'Y',
  `first_name` varchar(100) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL DEFAULT NULL,
  `last_name` varchar(100) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL DEFAULT NULL,
  `contact_number` varchar(30) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL DEFAULT NULL,
  `super_admin` tinyint(1) NULL DEFAULT 0,
  `remember_token` varchar(100) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `g2fa_secret` varchar(20) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL DEFAULT NULL,
  `two_factor_otp` varchar(20) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL DEFAULT NULL,
  `two_factor_otp_expires_at` int NULL DEFAULT NULL,
  `twofa_type` enum('google2fa','email','sms') CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL DEFAULT NULL,
  `login_token` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL DEFAULT NULL,
  `login_token_expiry` int NULL DEFAULT NULL,
  `reset_token` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL DEFAULT NULL,
  `reset_token_expiry` int NULL DEFAULT NULL,
  `password_changed` enum('N','Y') CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL DEFAULT 'N',
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 972 CHARACTER SET = utf8mb3 COLLATE = utf8mb3_general_ci ROW_FORMAT = COMPACT;

-- ----------------------------
-- Records of users
-- ----------------------------
INSERT INTO `users` VALUES (1, 'super.admin', '$2y$10$TywNEx6Vpf0uDzQJ07SLyu3D7ewDXuc6XmXQ1G78xsSbr1LfgoiiK', NULL, 'pktech.support@ibex.co', NULL, 'Y', 'System', 'Administrator', '03001234567', 1, 'MTlnyUl0rkrMfjCW6BPR61AhbHF5tnfbZOdmPCdruUlVI9eQ8Ic29iPZALzm', '2025-11-27 18:13:40', NULL, NULL, '2M5DWMGAU2I6Y6MB', '759999', 1652887297, NULL, NULL, NULL, NULL, NULL, 'Y');

-- ----------------------------
-- Table structure for web_chat
-- ----------------------------
DROP TABLE IF EXISTS `web_chat`;
CREATE TABLE `web_chat`  (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `created_at` int UNSIGNED NULL DEFAULT NULL,
  `updated_at` int UNSIGNED NULL DEFAULT NULL,
  `skill_name` varchar(40) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `social_datetime` int UNSIGNED NULL DEFAULT NULL,
  `department_id` int UNSIGNED NULL DEFAULT NULL,
  `department_name` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `chat_session_id` bigint UNSIGNED NULL DEFAULT NULL,
  `msg_id` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `user_ip` varchar(30) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `from_id` bigint UNSIGNED NULL DEFAULT NULL,
  `from_name` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `to_id` bigint UNSIGNED NULL DEFAULT NULL,
  `to_name` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `from_phone_no` varchar(30) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `from_email` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `msg_text` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL,
  `lead_id` bigint UNSIGNED NULL DEFAULT 0,
  `is_read` tinyint UNSIGNED NULL DEFAULT 0,
  `extension` int UNSIGNED NULL DEFAULT NULL,
  `is_owner` tinyint UNSIGNED NULL DEFAULT 0,
  `read_time` int UNSIGNED NULL DEFAULT 0,
  `reaction` varchar(40) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `reaction_user_id` int UNSIGNED NULL DEFAULT NULL,
  `is_attachment` tinyint UNSIGNED NULL DEFAULT 0,
  `internal_tags` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL,
  `internal_sentiment` varchar(16) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `response_text` varchar(25) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `status` varchar(20) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT 'NEW',
  `agent_name` varchar(20) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `web_chat_core_id` bigint UNSIGNED NULL DEFAULT NULL,
  `type` varchar(20) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT 'initial',
  `attachment_url` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `attachment_type` varchar(45) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `chat_session_closed` tinyint NULL DEFAULT 0,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `idx_session_id`(`chat_session_id` ASC) USING BTREE,
  INDEX `idx_lead_id`(`lead_id` ASC) USING BTREE,
  INDEX `idx_is_read`(`is_read` ASC) USING BTREE
) ENGINE = InnoDB CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = COMPACT;

-- ----------------------------
-- Records of web_chat
-- ----------------------------

-- ----------------------------
-- Table structure for yt_attachment
-- ----------------------------
DROP TABLE IF EXISTS `yt_attachment`;
CREATE TABLE `yt_attachment`  (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `social_type` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `page_id` varchar(60) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `parent_id` bigint UNSIGNED NULL DEFAULT NULL,
  `social_id` varchar(60) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `attachment_url` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL,
  `video_img_source` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL,
  `download_path` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `file_name` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `attachment_type` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `is_downloaded` tinyint(1) NULL DEFAULT 0,
  `client_id` int NULL DEFAULT NULL,
  `download_logs` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `download_time` int NULL DEFAULT NULL,
  `is_processed` tinyint NULL DEFAULT 0,
  `lead_id` bigint UNSIGNED NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `idx_page_id`(`page_id` ASC) USING BTREE,
  INDEX `idx_resource_id`(`social_id` ASC) USING BTREE,
  INDEX `idx_lead_id`(`lead_id` ASC) USING BTREE
) ENGINE = InnoDB CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of yt_attachment
-- ----------------------------

-- ----------------------------
-- Table structure for yt_comments
-- ----------------------------
DROP TABLE IF EXISTS `yt_comments`;
CREATE TABLE `yt_comments`  (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `created_at` int UNSIGNED NULL DEFAULT NULL,
  `updated_at` int UNSIGNED NULL DEFAULT NULL,
  `skill_name` varchar(40) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `social_datetime` int UNSIGNED NULL DEFAULT NULL,
  `type` varchar(20) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL COMMENT 'comment/comment-reply/message/message-reply',
  `page_id` varchar(60) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `post_id` varchar(60) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `comment_id` varchar(60) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL COMMENT 'unique social id from social media',
  `comment_parent_id` varchar(60) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `social_body` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL COMMENT 'contents/text',
  `social_from_id` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `social_from_name` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `is_owner` tinyint UNSIGNED NULL DEFAULT NULL COMMENT 'entity is by admin/user etc.',
  `no_of_interactions` int UNSIGNED NULL DEFAULT 0,
  `no_of_likes` int UNSIGNED NULL DEFAULT NULL COMMENT 'count of likes',
  `last_agent` int NULL DEFAULT 0,
  `agent_name` varchar(20) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `lead_id` bigint UNSIGNED NULL DEFAULT 0,
  `status` varchar(20) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT 'NEW',
  `is_lead_parsed` tinyint UNSIGNED NULL DEFAULT NULL,
  `permalink_url` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `internal_tags` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL,
  `social_tags` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL,
  `internal_sentiment` varchar(16) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `response_text` varchar(25) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `scrm_comment_id` bigint UNSIGNED NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `idx_create_at`(`created_at` ASC) USING BTREE,
  INDEX `idx_updated_at`(`updated_at` ASC) USING BTREE,
  INDEX `idx_lead_id`(`lead_id` ASC) USING BTREE,
  INDEX `idx_social_id`(`comment_id` ASC) USING BTREE,
  INDEX `idx_parent_id`(`post_id` ASC) USING BTREE
) ENGINE = InnoDB CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = COMPACT;

-- ----------------------------
-- Records of yt_comments
-- ----------------------------

-- ----------------------------
-- Table structure for yt_posts
-- ----------------------------
DROP TABLE IF EXISTS `yt_posts`;
CREATE TABLE `yt_posts`  (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `created_at` int UNSIGNED NULL DEFAULT NULL,
  `updated_at` int UNSIGNED NULL DEFAULT NULL,
  `ccm_campaign_id` int UNSIGNED NULL DEFAULT NULL,
  `skill_name` varchar(40) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `social_datetime` int UNSIGNED NULL DEFAULT NULL,
  `page_id` varchar(60) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `post_id` varchar(60) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL COMMENT 'unique social id from social media',
  `social_body` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL COMMENT 'contents/text',
  `is_attachment` tinyint UNSIGNED NULL DEFAULT 1,
  `social_from_id` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `social_from_name` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `is_owner` tinyint UNSIGNED NULL DEFAULT NULL COMMENT 'entity is by admin/user etc.',
  `no_of_interactions` int UNSIGNED NULL DEFAULT NULL,
  `no_of_likes` int UNSIGNED NULL DEFAULT NULL COMMENT 'count of likes',
  `no_of_shares` int NULL DEFAULT NULL,
  `last_agent` int NULL DEFAULT NULL,
  `lead_id` bigint UNSIGNED NULL DEFAULT 0,
  `status` varchar(20) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT 'NEW',
  `permalink_url` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `internal_tags` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL,
  `social_tags` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL,
  `internal_sentiment` varbinary(16) NULL DEFAULT NULL,
  `response_text` varbinary(25) NULL DEFAULT NULL,
  `type` varchar(10) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT 'post',
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `idx_create_at`(`created_at` ASC) USING BTREE,
  INDEX `idx_updated_at`(`updated_at` ASC) USING BTREE,
  INDEX `idx_lead_id`(`lead_id` ASC) USING BTREE,
  INDEX `idx_social_id`(`post_id` ASC) USING BTREE,
  INDEX `idx_parent_id`(`page_id` ASC) USING BTREE
) ENGINE = InnoDB CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = COMPACT;

-- ----------------------------
-- Records of yt_posts
-- ----------------------------

SET FOREIGN_KEY_CHECKS = 1;
