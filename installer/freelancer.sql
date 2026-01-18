CREATE TABLE `userlist` (
  `user_id` int(11) NOT NULL PRIMARY KEY AUTO_INCREMENT,
  `email` varchar(255) NOT NULL UNIQUE KEY,
  `password` varchar(255) NOT NULL,
  `fullname` varchar(255) NOT NULL,
  `account_type` varchar(20) NOT NULL DEFAULT 'standard',
  `reset_id` int(11) NOT NULL UNIQUE KEY,
  `category` varchar(255) DEFAULT NULL,
  `year_experience` int(11) DEFAULT NULL,
  `portfolio` varchar(255) DEFAULT NULL,
  `bio` text,
  `price_rate` decimal(12,2) DEFAULT NULL,
  `availability` int(11) DEFAULT NULL,
  `project_type` varchar(50) DEFAULT NULL,
  `company_name` varchar(255) DEFAULT NULL,
  `industry` varchar(255) DEFAULT NULL,
  `commitment` varchar(50) DEFAULT NULL,
  `budget` decimal(12,2) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `description` text,
  `skills` text,
  `country` varchar(100) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `state` varchar(100) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE `user_posts` (
  `post_id` int(11) NOT NULL PRIMARY KEY AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `type` varchar(20) NOT NULL DEFAULT 'job',
  `title` varchar(255) NOT NULL,
  `jobtype` varchar(100) NOT NULL,
  `category` varchar(150) NOT NULL,
  `location` varchar(150) NOT NULL,
  `minbudget` decimal(12,2) DEFAULT NULL,
  `maxbudget` decimal(12,2) DEFAULT NULL,
  `keywords` text,
  `description` text NOT NULL,
  `attachment` varchar(255) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'open',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE `applications` (
  `id` int(11) NOT NULL PRIMARY KEY AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `post_id` int(11) NOT NULL,
  `post_type` varchar(20) NOT NULL DEFAULT 'job',
  `cover_letter` text NOT NULL,
  `bid_amount` decimal(12,2) DEFAULT NULL,
  `estimated_duration` varchar(100) DEFAULT NULL,
  `source` varchar(50) DEFAULT 'freelancer',
  `status` varchar(20) NOT NULL DEFAULT 'submitted',
  `viewed` tinyint(1) NOT NULL DEFAULT 0,
  `employer_note` text,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE `contracts` (
  `id` int(11) NOT NULL PRIMARY KEY AUTO_INCREMENT,
  `job_id` int(11) NOT NULL,
  `application_id` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  `freelancer_id` int(11) NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'pending',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL PRIMARY KEY AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `application_id` int(11) DEFAULT NULL,
  `message_id` int(11) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `body` text NOT NULL,
  `type` varchar(50) NOT NULL,
  `action_url` varchar(255) DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `is_seen` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE `messages` (
  `id` int(11) NOT NULL PRIMARY KEY AUTO_INCREMENT,
  `to_id` int(11) NOT NULL,
  `from_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'unread',
  `visibility` varchar(20) NOT NULL DEFAULT 'inbox',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL PRIMARY KEY AUTO_INCREMENT,
  `contract_id` int(11) NOT NULL,
  `reviewer_id` int(11) NOT NULL,
  `reviewee_id` int(11) NOT NULL,
  `rating` int(11) NOT NULL,
  `comment` text NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY `unique_review_per_contract` (`contract_id`, `reviewer_id`)
);
