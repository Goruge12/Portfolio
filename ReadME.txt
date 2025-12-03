Portfolio Website - Mario Lopez Perez
-------------------------------------

This project is my personal portfolio website for the course requirement.
It includes a homepage, an about me page, a projects page, and a contact page.
All pages share the same navigation bar and layout. The site also includes 
dark mode, centered text, alt text for images, and working links throughout.

File Structure
--------------
index.html          - Home page
about.html          - About me page
projects.html       - Projects page
contact.html        - Contact page

css/styles.css      - Main stylesheet
js/script.js        - JavaScript used for dark mode, footer year, and form checks

images/             - Contains all the images used on the website
files/              - Contains my resume (PDF)

PHP and Database Files
----------------------
login.php           - Admin login page
logout.php          - Logs out the admin
admin.php           - Simple admin dashboard page
admins.php          - Optional page to help create admin accounts
contact-form-handler.php  - Saves contact messages to the database

db/create_db.sql    - SQL script to create the database and tables

How to Run the Site
-------------------
1. Move the entire project folder into the XAMPP "htdocs" directory.
2. Start Apache and MySQL in the XAMPP Control Panel.
3. Open a browser and go to:
   http://localhost/Portfolio/index.html

Database Setup
--------------
1. Open phpMyAdmin.
2. Create a database named: portfolio_db
3. Go to the "Import" tab and run the SQL file:
   db/create_db.sql

How to Add an Admin User
------------------------
Since the login page checks the database, at least one admin account must be 
added to the "admins" table.

To add an admin:

1. In phpMyAdmin, open the database: portfolio_db
2. Click on the table: admins
3. Click "Insert"
4. Fill in the fields:
   - username: choose any username
   - password_hash: use PHP to generate a hash (example below)

You can generate a password hash by creating a small PHP file such as:

<?php
echo password_hash("yourpassword", PASSWORD_DEFAULT);
?>

Run this file in the browser, copy the output hash, and paste it into the 
password_hash field in phpMyAdmin.

5. Save the new row. You can now log in with the username and the password 
you hashed.

Notes
-----
- The contact form checks for a valid name and email.
- The message field only checks that it is not empty.
- All images and files must stay in their folders for the paths to work.
- The resume is downloaded from the "files" folder.
