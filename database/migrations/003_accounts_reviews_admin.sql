-- Run this ONCE on a gsl_database created before Phase 4.
-- Adds admin accounts, the wishlist and reviews.

USE gsl_database;

-- Users: 'admin' can open the admin area (admin/). Make someone an admin with:
--   UPDATE users SET role = 'admin' WHERE username = 'your-username';
ALTER TABLE users
  ADD COLUMN role ENUM('user','admin') NOT NULL DEFAULT 'user' AFTER password;

-- Wishlist and reviews point to a destination by its slug (not its id), so re-importing
-- seed.sql, which deletes and re-creates the destinations, keeps them.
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
