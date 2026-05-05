-- DATABASE UPDATES FOR TRAILER AND PROFILE PHOTO FEATURES
-- Run these SQL commands in phpMyAdmin to add the required columns

-- ============================================================
-- 1. ADD TRAILER URL COLUMN TO MOVIES TABLE
-- ============================================================
-- This stores the YouTube trailer URL for each movie
-- Example: https://www.youtube.com/watch?v=dQw4w9WgXcQ

ALTER TABLE movies ADD COLUMN trailer_url VARCHAR(255) DEFAULT NULL;

-- ============================================================
-- 2. ADD PROFILE PHOTO COLUMN TO USERS TABLE
-- ============================================================
-- This stores the path to the user's profile photo
-- Example: uploads/profiles/user_123.jpg

ALTER TABLE users ADD COLUMN profile_photo VARCHAR(255) DEFAULT NULL;

-- ============================================================
-- OPTIONAL: Update existing movies with sample trailer URLs
-- ============================================================
-- Uncomment and modify these if you want to add trailers to existing movies
-- UPDATE movies SET trailer_url = 'https://www.youtube.com/watch?v=SAMPLE_ID' WHERE id = 1;
-- UPDATE movies SET trailer_url = 'https://www.youtube.com/watch?v=SAMPLE_ID' WHERE id = 2;

-- ============================================================
-- VERIFICATION QUERIES
-- ============================================================
-- Run these to verify the columns were added successfully

-- Check movies table structure
SHOW COLUMNS FROM movies LIKE 'trailer_url';

-- Check users table structure  
SHOW COLUMNS FROM users LIKE 'profile_photo';

-- Count movies with trailers
SELECT COUNT(*) as movies_with_trailers FROM movies WHERE trailer_url IS NOT NULL AND trailer_url != '';

-- Count users with profile photos
SELECT COUNT(*) as users_with_photos FROM users WHERE profile_photo IS NOT NULL AND profile_photo != '';
