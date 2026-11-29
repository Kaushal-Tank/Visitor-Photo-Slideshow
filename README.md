# Visitor Photo Slideshow

A small PHP and MySQL web application that allows visitors to submit their name and upload photos. Uploaded photos are displayed in a shared slideshow, along with photos uploaded by previous visitors.

## Features

- Visitors submit their name without creating an account.
- Returning visitors are matched by normalized name.
- Visitors can select and upload multiple photos.
- The upload form previews selected images and allows individual selections to be removed.
- Visitors must confirm that their photos may be displayed publicly.
- The server validates image uploads and generates unique stored filenames.
- The slideshow displays photos from all visitors and shows the contributor's name.
- Slideshow controls include previous, next and play/pause.
- The slideshow advances automatically every 5 seconds.
- The browser refreshes the slideshow photo list every 30 seconds.
- The upload interface displays upload progress and success/error messages.

## Technology

- PHP (vanilla PHP)
- MySQL
- PDO
- HTML
- CSS
- JavaScript
- XAMPP / Apache for local development
- phpMyAdmin for database administration

## Project files

| File or folder | Purpose |
|---|---|
| `index.php` | Renders the slideshow screen and upload modal. |
| `config.php` | Contains database constants and upload settings used by the application. |
| `functions.php` | Contains database access, visitor-name handling, upload validation and file-saving helpers. |
| `photos.php` | Returns the photo list as JSON for the slideshow. |
| `upload.php` | Validates and processes visitor photo uploads. |
| `script.js` | Handles the slideshow, upload modal, previews, progress and periodic refresh. |
| `style.css` | Contains the interface styling, responsive layout and animations. |
| `visitor_slideshow.sql` | Creates the database and its tables. |
| `db.php` | Contains a separate commented PDO connection example. The running application currently obtains its connection through `getPDO()` in `functions.php` using settings from `config.php`. |
| `uploads/` | Stores uploaded image files. Its `.htaccess` file restricts access to permitted image extensions and disables directory listing / PHP execution where supported. |

## Requirements

- XAMPP with Apache and MySQL.
- A PHP version that supports the syntax used by the project (PHP 8 or later is recommended).
- PHP extensions used by the application: PDO MySQL, Fileinfo, and mbstring.
- A browser with JavaScript enabled.

## Local setup with XAMPP

1. Start Apache and MySQL from the XAMPP Control Panel.
2. Copy the project folder into `C:\xampp\htdocs\`.
3. Open phpMyAdmin at `http://localhost/phpmyadmin/`.
4. Select the **Import** tab.
5. Choose `visitor_slideshow.sql` from the project folder and import it.
6. Confirm the database `visitor_slideshow` and the `visitors` and `photos` tables were created.
7. Open `config.php` and check the database constants:
   - `DB_HOST` is `localhost`.
   - `DB_NAME` is `visitor_slideshow`.
   - `DB_USER` is `root` for the standard local XAMPP setup.
   - `DB_PASS` is empty for a standard XAMPP installation. Change it if the local MySQL account has a password.
8. Ensure Apache can write to the `uploads/` directory.
9. Open the application in a browser.

If the folder is named `Assignment-1 LLM`, use:

`http://localhost/Assignment-1%20LLM/`

If you rename the folder to `Visitor-Photo-Slideshow`, use:

`http://localhost/Visitor-Photo-Slideshow/`

## How to use

1. Open the application URL.
2. Select the **+ / Add photos** button.
3. Enter a visitor name.
4. Select one or more JPG, JPEG, PNG or WEBP photos.
5. Review the previews and remove any photo that should not be uploaded.
6. Tick the consent checkbox to confirm the photos may be publicly displayed.
7. Select **Upload**.
8. After a successful upload, the slideshow refreshes and can display the new photos.
9. Use previous, next and play/pause controls as required.

## Current upload rules

- Allowed image formats: JPG, JPEG, PNG and WEBP.
- Maximum size: 5 MB per photo.
- Maximum files per upload request: 10.
- The slideshow advances every 5 seconds.
- The photo list is fetched again every 30 seconds.
- The upload endpoint checks both the filename extension and the detected MIME type, and also checks that the file can be read as an image.

## Important implementation notes

- The application is designed for local use with XAMPP; no deployment is included.
- Database credentials are currently defined as constants in `config.php`. The application does not currently load `.env` files.
- `db.php` is a separate commented PDO example and is not the connection path used by the current application. The active connection is `getPDO()` in `functions.php`.
- Visitor identity is based on a normalized name, not a verified unique identity. Two different people with the same normalized name will be treated as the same visitor.
- The slideshow is public to anyone who can access the application. Visitors must consent before uploading.
- The app does not currently provide visitor accounts, photo deletion controls or an administrative moderation interface.
