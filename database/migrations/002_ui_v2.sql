-- Run this ONCE on a gsl_database created before Phase 3 (the v2 UI).
-- Adds what the new pages need. Then re-import database/seed.sql to fill the new destination columns.

USE gsl_database;

-- Destinations: filters, season badges and map pins
ALTER TABLE destinations
  ADD COLUMN tags        VARCHAR(255)  NOT NULL DEFAULT '' AFTER province,   -- comma-separated: "Heritage,Hill country"
  ADD COLUMN best_months VARCHAR(40)   NOT NULL DEFAULT '' AFTER best_time,  -- comma-separated month numbers: "1,2,3"
  ADD COLUMN latitude    DECIMAL(8,5)  NULL AFTER map_query,
  ADD COLUMN longitude   DECIMAL(8,5)  NULL AFTER latitude;

-- Bookings: stay type, extras and a status for the booking wizard
ALTER TABLE bookings
  ADD COLUMN accommodation VARCHAR(20)  NULL AFTER duration,                -- budget | comfort | luxury
  ADD COLUMN extras        VARCHAR(255) NULL AFTER accommodation,           -- comma-separated extra keys
  ADD COLUMN status        ENUM('pending','confirmed','cancelled') NOT NULL DEFAULT 'pending' AFTER special_requests;
