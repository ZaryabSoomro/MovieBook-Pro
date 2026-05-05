# MOVIE BADGE FILTER - SETUP INSTRUCTIONS

## 🔧 The Problem
The badge filter wasn't working because:
1. The badge column didn't exist in the database
2. Even after adding it, the admin pages weren't saving badge values

## ✅ What I Fixed
I've now re-enabled the badge functionality in:
- `admin/add_movie.php` - Now saves badge when adding movies
- `admin/edit_movie.php` - Now saves badge when editing movies

## 📋 Steps to Complete Setup

### Step 1: Add the Badge Column to Database
1. Open phpMyAdmin (http://localhost/phpmyadmin)
2. Select the `movie_booking_system` database  
3. Click the **SQL** tab
4. Copy and paste this command:
   ```sql
   ALTER TABLE movies ADD COLUMN badge VARCHAR(50) DEFAULT NULL;
   ```
5. Click **Go** to execute

### Step 2: Test the Setup
1. Go to http://localhost/movie_booking_system_new/badge_diagnostic.php
2. This will show you:
   - ✅ If the badge column exists
   - 📊 Which movies have badges
   - 🔍 What steps to take next

### Step 3: Assign Badges to Movies
1. Go to `admin/movies.php`
2. Click **Edit** on any movie
3. In the "Badge / Category" dropdown, select:
   - Gold Class
   - Silver Screen
   - Platinum Suite
   - OR leave as "None (Standard)"
4. Click "Update Movie"
5. Repeat for 2-3 more movies with different badges

### Step 4: Test the Filter
1. Go to the home page (`index.php`)
2. Click the filter buttons:
   - **Gold Class** - should show only Gold movies
   - **Silver Screen** - should show only Silver movies
   - **Platinum Suite** - should show only Platinum movies
   - **All Movies** - should show everything
3. Try the search box too!

## 🎯 Expected Result
After completing these steps:
- You can assign badges when adding/editing movies
- The home page filter buttons will work
- The admin movies page filter will work
- The search feature will work alongside filters

## ⚠️ If You Get Errors
If you see "Unknown column badge" error:
- You haven't completed Step 1 yet
- Run the diagnostic (Step 2) to confirm
