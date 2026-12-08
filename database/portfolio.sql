-- InfinityFree/phpMyAdmin compatible schema.
-- Select if0_43629019_Portfolio before importing this file.
-- Database creation and database switching are intentionally omitted because
-- shared-hosting users are not permitted to create or switch databases.

CREATE TABLE IF NOT EXISTS portfolio_project (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(180) NOT NULL,
  slug VARCHAR(200) NOT NULL UNIQUE,
  description TEXT NOT NULL,
  long_description TEXT NOT NULL,
  problem_statement TEXT NOT NULL,
  objective TEXT NOT NULL,
  outcome TEXT NOT NULL,
  role VARCHAR(180) NOT NULL,
  health_concepts TEXT NOT NULL,
  tech_stack VARCHAR(500) NOT NULL,
  key_features TEXT NOT NULL,
  architecture_note VARCHAR(300) NOT NULL,
  challenges TEXT NOT NULL,
  challenges_solution TEXT NOT NULL,
  lessons_learned TEXT NOT NULL,
  image VARCHAR(255) NOT NULL,
  live_demo_url VARCHAR(500) NOT NULL,
  source_code_url VARCHAR(500) NOT NULL,
  documentation_url VARCHAR(500) NOT NULL,
  featured TINYINT(1) NOT NULL DEFAULT 0,
  sort_order INT UNSIGNED NOT NULL DEFAULT 0,
  created_at DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  updated_at DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
  INDEX idx_project_featured (featured, sort_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS portfolio_skill (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  category VARCHAR(30) NOT NULL,
  proficiency SMALLINT UNSIGNED NULL,
  sort_order INT UNSIGNED NOT NULL DEFAULT 0,
  INDEX idx_skill_category (category, sort_order, name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS portfolio_education (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  institution VARCHAR(200) NOT NULL,
  degree VARCHAR(200) NOT NULL,
  location VARCHAR(180) NOT NULL,
  start_date VARCHAR(50) NOT NULL,
  end_date VARCHAR(50) NOT NULL,
  status VARCHAR(100) NOT NULL,
  description TEXT NOT NULL,
  sort_order INT UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS portfolio_experience (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  organization VARCHAR(200) NOT NULL,
  position VARCHAR(200) NOT NULL,
  location VARCHAR(180) NOT NULL,
  start_date VARCHAR(60) NOT NULL,
  end_date VARCHAR(60) NOT NULL,
  experience_type VARCHAR(20) NOT NULL DEFAULT 'professional',
  summary TEXT NOT NULL,
  responsibilities TEXT NOT NULL,
  tools_used VARCHAR(300) NOT NULL,
  sort_order INT UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS portfolio_research (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(250) NOT NULL,
  category VARCHAR(30) NOT NULL DEFAULT 'digital_health',
  status VARCHAR(20) NOT NULL DEFAULT 'ongoing',
  description TEXT NOT NULL,
  methodology TEXT NOT NULL,
  tools_used VARCHAR(300) NOT NULL,
  outcome TEXT NOT NULL,
  link VARCHAR(500) NOT NULL,
  sort_order INT UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS portfolio_certificate (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(220) NOT NULL,
  issuer VARCHAR(200) NOT NULL,
  date VARCHAR(60) NOT NULL,
  category VARCHAR(20) NOT NULL DEFAULT 'professional',
  relevance TEXT NOT NULL,
  credential_url VARCHAR(500) NOT NULL,
  sort_order INT UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS portfolio_contactmessage (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(254) NOT NULL,
  subject VARCHAR(200) NOT NULL,
  message TEXT NOT NULL,
  created_at DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  is_read TINYINT(1) NOT NULL DEFAULT 0,
  INDEX idx_contact_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS portfolio_resumeaccess (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(120) NOT NULL,
  organization VARCHAR(160) NOT NULL DEFAULT '',
  role VARCHAR(160) NOT NULL DEFAULT '',
  reason TEXT NOT NULL,
  contact_number VARCHAR(40) NOT NULL DEFAULT '',
  email VARCHAR(254) NOT NULL,
  organization_website VARCHAR(500) NOT NULL DEFAULT '',
  accessed_at DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  revoked TINYINT(1) NOT NULL DEFAULT 0,
  INDEX idx_resume_accessed (accessed_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS portfolio_resume (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(200) NOT NULL DEFAULT 'Resume',
  file VARCHAR(255) NOT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  updated_at DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS portfolio_sitesettings (
  id BIGINT UNSIGNED NOT NULL PRIMARY KEY,
  availability_text VARCHAR(240) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS portfolio_sitemedia (
  id BIGINT UNSIGNED NOT NULL PRIMARY KEY,
  profile_photo VARCHAR(255) NOT NULL DEFAULT '',
  sidebar_photo VARCHAR(255) NOT NULL DEFAULT '',
  footer_photo VARCHAR(255) NOT NULL DEFAULT '',
  social_preview VARCHAR(255) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
