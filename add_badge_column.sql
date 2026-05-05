-- Add badge column to movies table
-- Run this SQL command in phpMyAdmin or MySQL command line

ALTER TABLE movies ADD COLUMN badge VARCHAR(50) DEFAULT NULL;

-- Optional: Update some existing movies with badges for testing
-- UPDATE movies SET badge = 'Gold' WHERE id = 1;
-- UPDATE movies SET badge = 'Silver' WHERE id = 2;
-- UPDATE movies SET badge = 'Platinum' WHERE id = 3;
