<?php
declare(strict_types=1);

// ---- Database (default XAMPP credentials) ----
const DB_HOST = 'localhost';
const DB_NAME = 'visitor_slideshow';
const DB_USER = 'root';
const DB_PASS = '';

// ---- Uploads ----
const UPLOAD_DIR = __DIR__ . '/uploads/';   // where files are stored on disk
const UPLOAD_URL = 'uploads/';              // path the browser uses (saved in photos.file_path)
const MAX_FILE_SIZE = 5 * 1024 * 1024;      // 5 MB per photo
const MAX_FILES_PER_UPLOAD = 10;

// Allowed extension => the MIME type it must really have
const ALLOWED_EXTENSIONS = [
    'jpg'  => 'image/jpeg',
    'jpeg' => 'image/jpeg',
    'png'  => 'image/png',
    'webp' => 'image/webp',
];
// MIME type => extension used for the stored file
const STORED_EXTENSION = [
    'image/jpeg' => 'jpg',
    'image/png'  => 'png',
    'image/webp' => 'webp',
];

// Never print PHP errors into JSON responses; write them to the PHP error log instead.
ini_set('display_errors', '0');
ini_set('log_errors', '1');
