-- GO SRILANKA database schema
-- Fresh install (or import both files in phpMyAdmin, in this order):
--   mysql -u root < database/schema.sql
--   mysql -u root < database/seed.sql

CREATE DATABASE IF NOT EXISTS gsl_database
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE gsl_database;

CREATE TABLE IF NOT EXISTS users (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username    VARCHAR(50)  NOT NULL UNIQUE,
  email       VARCHAR(255) NOT NULL UNIQUE,
  password    VARCHAR(255) NOT NULL,              -- password_hash() output
  role        ENUM('user','admin') NOT NULL DEFAULT 'user',   -- admin = can open admin/
  created_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS bookings (
  id                INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id           INT UNSIGNED NULL,
  full_name         VARCHAR(100) NOT NULL,
  email             VARCHAR(255) NOT NULL,
  phone             VARCHAR(20)  NULL,
  destination       VARCHAR(50)  NOT NULL,
  adults            TINYINT UNSIGNED NOT NULL DEFAULT 1,
  children          TINYINT UNSIGNED NOT NULL DEFAULT 0,
  travel_date       DATE         NOT NULL,
  duration          SMALLINT UNSIGNED NOT NULL,
  accommodation     VARCHAR(20)  NULL,                   -- budget | comfort | luxury
  extras            VARCHAR(255) NULL,                   -- comma-separated extra keys
  special_requests  TEXT         NULL,
  status            ENUM('pending','confirmed','cancelled') NOT NULL DEFAULT 'pending',
  created_at        TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_bookings_user (user_id),
  CONSTRAINT fk_bookings_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ---------- Destinations (one row per city page; add a row to add a city) ----------
CREATE TABLE IF NOT EXISTS destinations (
  id                INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  slug              VARCHAR(60)  NOT NULL UNIQUE,        -- used in the URL: destination.php?slug=kandy
  name              VARCHAR(80)  NOT NULL UNIQUE,        -- "Kandy" (also the value stored on bookings)
  title             VARCHAR(120) NOT NULL,               -- page heading: "Kandy City"
  province          VARCHAR(80)  NOT NULL,
  tags              VARCHAR(255) NOT NULL DEFAULT '',    -- comma-separated interests: "Heritage,Hill country"
  tagline          VARCHAR(255) NOT NULL,               -- line under the heading
  image             VARCHAR(120) NOT NULL,               -- file in assets/img/ (card + hero)
  card_summary      VARCHAR(255) NOT NULL,               -- text on the Destinations card
  card_highlights   TEXT         NOT NULL,               -- one highlight per line
  best_time         VARCHAR(80)  NOT NULL,
  best_months       VARCHAR(40)  NOT NULL DEFAULT '',    -- comma-separated month numbers: "1,2,3"
  nearby           VARCHAR(255) NULL,
  about             TEXT         NOT NULL,               -- paragraphs separated by a blank line
  about_highlights  TEXT         NULL,                   -- one bullet per line
  map_query         VARCHAR(120) NOT NULL,               -- search text for the embedded map
  latitude          DECIMAL(8,5) NULL,                   -- map pin position
  longitude         DECIMAL(8,5) NULL,
  tour_name         VARCHAR(120) NOT NULL,               -- label in the booking form
  sort_order        SMALLINT     NOT NULL DEFAULT 0,
  is_published      TINYINT(1)   NOT NULL DEFAULT 1,
  created_at        TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at        TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS destination_facts (              -- the 4 figures under the hero
  id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  destination_id  INT UNSIGNED NOT NULL,
  value           VARCHAR(40)  NOT NULL,                   -- "~500m"
  label           VARCHAR(80)  NOT NULL,                   -- "Elevation"
  sort_order      SMALLINT     NOT NULL DEFAULT 0,
  CONSTRAINT fk_facts_destination FOREIGN KEY (destination_id) REFERENCES destinations(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS destination_seasons (            -- "Best Time to Visit" cards
  id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  destination_id  INT UNSIGNED NOT NULL,
  name            VARCHAR(60)  NOT NULL,                   -- "Peak Season"
  period          VARCHAR(80)  NOT NULL,                   -- "December to April"
  description     VARCHAR(255) NOT NULL,
  sort_order      SMALLINT     NOT NULL DEFAULT 0,
  CONSTRAINT fk_seasons_destination FOREIGN KEY (destination_id) REFERENCES destinations(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS destination_activities (         -- "Featured Activities" cards
  id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  destination_id  INT UNSIGNED NOT NULL,
  title           VARCHAR(120) NOT NULL,
  description     VARCHAR(500) NOT NULL,
  image           VARCHAR(120) NOT NULL,                   -- file in assets/img/
  image_alt       VARCHAR(160) NOT NULL,
  sort_order      SMALLINT     NOT NULL DEFAULT 0,
  CONSTRAINT fk_activities_destination FOREIGN KEY (destination_id) REFERENCES destinations(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------- Wishlist and reviews ----------
-- They point to a destination by its slug (not its id), so re-importing seed.sql,
-- which deletes and re-creates the destinations, keeps them.
CREATE TABLE IF NOT EXISTS wishlist (
  user_id           INT UNSIGNED NOT NULL,
  destination_slug  VARCHAR(60)  NOT NULL,
  created_at        TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (user_id, destination_slug),
  CONSTRAINT fk_wishlist_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS reviews (
  id                INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id           INT UNSIGNED NOT NULL,
  destination_slug  VARCHAR(60)  NOT NULL,
  rating            TINYINT UNSIGNED NOT NULL,           -- 1 to 5
  comment           TEXT         NOT NULL,
  created_at        TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at        TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_reviews_user_destination (user_id, destination_slug),   -- one review per traveller per place
  INDEX idx_reviews_destination (destination_slug),
  CONSTRAINT chk_reviews_rating CHECK (rating BETWEEN 1 AND 5),
  CONSTRAINT fk_reviews_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS contacts (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  full_name   VARCHAR(100) NOT NULL,
  email       VARCHAR(255) NOT NULL,
  subject     VARCHAR(150) NOT NULL,
  message     TEXT         NOT NULL,
  created_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
