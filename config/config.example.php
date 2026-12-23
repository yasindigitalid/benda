<?php
/**
 * Site configuration (example). Copy to config.php and fill in; config.php is not stored in Git.
 * Edit these values when deploying to production (cPanel / shared hosting).
 */
declare(strict_types=1);

// Public, canonical address of the site (no trailing slash). Used for SEO tags & sitemap.
const SITE_URL = 'https://www.berkahnusantaradamai.com';

// 'production' hides PHP errors; 'development' shows them.
const APP_ENV = 'production';

/*
 * MySQL / MariaDB — required for the admin panel (/admin).
 * Import database/schema.sql first. Leave DB_NAME empty to run the website without a database:
 * content then comes from config/data.php and inquiries go to storage/inquiries.csv.
 */
const DB_HOST = '127.0.0.1';
const DB_PORT = 3306;
const DB_NAME = 'benda';
const DB_USER = 'nama_user_database';
const DB_PASS = 'password_database';

// Folder for file-based storage (protected from web access via .htaccess).
const STORAGE_PATH = __DIR__ . '/../storage';

// Minimum seconds between two form submissions from the same visitor.
const FORM_RATE_LIMIT = 30;
