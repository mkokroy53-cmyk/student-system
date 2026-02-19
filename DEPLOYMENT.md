# Quick Deployment Guide

## Step 1: Push to GitHub

```bash
cd c:\wamp64\www\student_system
git init
git add .
git commit -m "Initial commit - Student Registration System"
git branch -M main
git remote add origin https://github.com/YOUR_USERNAME/student-system.git
git push -u origin main
```

## Step 2: Choose Hosting (Recommended Free Options)

### Option A: InfinityFree (Easiest - FREE)
1. Sign up at https://infinityfree.net
2. Create new account/website
3. Upload files via File Manager or FTP
4. Go to MySQL Databases → Create database
5. Import database.sql via phpMyAdmin
6. Update config.php with provided database credentials
7. Share your URL: http://yoursite.infinityfreeapp.com

### Option B: 000webhost (FREE)
1. Sign up at https://www.000webhost.com
2. Create new website
3. Upload files via File Manager
4. Create MySQL database
5. Import database.sql
6. Update config.php
7. Share URL: http://yoursite.000webhostapp.com

### Option C: Heroku (FREE tier available)
1. Install Heroku CLI
2. Create Heroku app: `heroku create your-app-name`
3. Add ClearDB MySQL: `heroku addons:create cleardb:ignite`
4. Get database URL: `heroku config:get CLEARDB_DATABASE_URL`
5. Update config.php with Heroku database credentials
6. Deploy: `git push heroku main`

## Step 3: Create Admin Account
1. Visit: http://yoursite.com/create_admin.php
2. Create your admin username and password
3. Delete or secure create_admin.php after use

## Step 4: Share Links
- **For Students**: http://yoursite.com/index.php
- **For You (Admin)**: http://yoursite.com/admin_login.php

## Important Security Notes
- Never share your admin credentials
- Use strong passwords
- Consider adding HTTPS (most free hosts provide it)
- Delete create_admin.php after creating your account
