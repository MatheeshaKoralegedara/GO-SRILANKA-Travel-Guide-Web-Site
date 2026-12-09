-- Run this ONCE on an existing gsl_database created before v2.
-- It links each booking to the user who made it, so a booking page shows only that user's booking.
-- Older bookings keep user_id = NULL (they were made before login was required).

USE gsl_database;

ALTER TABLE bookings
  ADD COLUMN user_id INT NULL AFTER id,
  ADD COLUMN created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  ADD INDEX idx_bookings_user (user_id);

ALTER TABLE contacts
  ADD COLUMN created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP;
