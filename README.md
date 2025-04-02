# CaroCrate - PHP/MariaDB Version

This is the PHP/MariaDB version of the CaroCrate car marketplace application.

## Installation Instructions

1. Move this entire directory (`php_project`) to your XAMPP htdocs folder
2. Start Apache and MySQL servers in XAMPP
3. Open your web browser and navigate to http://localhost/php_project/init_db.php
4. Follow the instructions to initialize the database
5. Once the database is initialized, you can access the site at http://localhost/php_project/

## Admin Access

After initializing the database, you can log in with the following admin credentials:

- Email: admin@carocrate.com
- Password: admin123

## Files and Directory Structure

- `assets/` - CSS, JS, and image files
- `config/` - Configuration files including database connection
- `controllers/` - PHP controller files that handle business logic
- `includes/` - Common components like header and footer
- `models/` - Database models
- `uploads/` - Directory for user-uploaded files
- `views/` - PHP view files including brands and car models
- `index.php` - Homepage
- `init_db.php` - Database initialization script
- `database_setup.sql` - SQL database structure

## Development Notes

- This application was converted from a Node.js/Express/MongoDB application to PHP/MariaDB
- The frontend assets (CSS, JS, images) were preserved from the original application
- The backend functionality was rewritten in PHP
