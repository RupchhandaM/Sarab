# Sarab WordPress Project

This repository contains the WordPress project for the Sarab theme and homepage customization.

## Requirements
- XAMPP / local web server
- PHP 8+
- MySQL / MariaDB
- WordPress installed in the project root

## Local setup
1. Place this project in your local web root (for example `C:/xampp/htdocs/sarab`)
2. Create or restore your WordPress database
3. Update `wp-config.php` with your database credentials
4. Start Apache and MySQL from XAMPP
5. Open the site in the browser and run the WordPress setup if needed

## Important
- Do not commit your real `wp-config.php` file
- Keep `wp-content/uploads/` out of version control when possible

## Notes
- The theme files are inside `wp-content/themes/sarab/`
- The homepage ACF-related logic is handled in the theme files
