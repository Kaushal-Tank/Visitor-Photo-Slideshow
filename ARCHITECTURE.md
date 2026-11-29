# Architecture

## 1. Overview

Visitor Photo Slideshow is a small PHP application with a browser-based frontend, PHP request handlers, a MySQL database and a local image directory.

The frontend is rendered by `index.php`. JavaScript calls `photos.php` to retrieve slideshow data and `upload.php` to submit visitor names and images. PHP uses PDO to communicate with MySQL. Image files are stored on disk in `uploads/`, while their metadata and visitor relationship are stored in MySQL.

## 2. Technology stack

| Technology | Use in this project |
|---|---|
| PHP | Renders the page and processes photo upload / photo-list requests. |
| MySQL | Stores visitor records and photo metadata. |
| PDO | Provides prepared database statements and database access. |
| phpMyAdmin | Used to create and inspect the local MySQL database. |
| HTML | Defines the slideshow and upload form structure. |
| CSS | Provides visual styling, responsive layout and transitions. |
| JavaScript | Controls slideshow playback, upload previews, progress and periodic refresh. |
| XAMPP / Apache | Runs the application locally. |

## 3. Main components

### Frontend

- `index.php` renders the slideshow area, top bar, upload modal, controls and toast container.
- `style.css` styles the slideshow, modal, controls, upload previews, progress indicator and responsive layout.
- `script.js` controls slideshow playback, requests the photo list, previews selected files, sends upload requests and refreshes the slideshow.

### PHP request handlers

- `photos.php` accepts GET requests and returns photo IDs, image URLs and visitor display names as JSON.
- `upload.php` accepts POST requests, validates visitor information and uploaded images, creates or reuses the visitor record, saves images and inserts photo metadata.

### Shared PHP functions and configuration

- `config.php` defines database constants and upload settings.
- `functions.php` provides `getPDO()`, JSON response handling, visitor-name normalization/validation, visitor lookup/creation, upload validation and file-saving helpers.
- `db.php` is a separate commented PDO example. It is not the active database connection used by the current request handlers.

### Persistence

- MySQL stores visitor and photo metadata.
- The `uploads/` directory stores the actual image files.
- `uploads/.htaccess` disables directory listing and attempts to restrict access to accepted image extensions and prevent PHP execution when supported by the Apache/PHP configuration.

## 4. Database design

The database is named `visitor_slideshow`.

### `visitors`

| Column | Purpose |
|---|---|
| `visitor_id` | Unsigned auto-increment primary key. |
| `visitor_name` | Visitor's normalized name; unique under a case-insensitive collation. |
| `created_at` | Timestamp when the visitor record was created. |

### `photos`

| Column | Purpose |
|---|---|
| `photo_id` | Unsigned auto-increment primary key. |
| `visitor_id` | Foreign key referencing `visitors.visitor_id`. |
| `filename` | Original filename retained as metadata. |
| `file_path` | Relative browser path to the stored image. |
| `file_size` | File size in bytes. |
| `mime_type` | Detected image MIME type. |
| `uploaded_at` | Timestamp when the photo record was created. |

### Relationship

One visitor can have many photos. Each photo belongs to one visitor. The foreign key uses `ON DELETE CASCADE` and `ON UPDATE CASCADE`.

```mermaid
erDiagram
    VISITORS ||--o{ PHOTOS : uploads
    VISITORS {
        INT visitor_id PK
        VARCHAR visitor_name UK
        TIMESTAMP created_at
    }
    PHOTOS {
        INT photo_id PK
        INT visitor_id FK
        VARCHAR filename
        VARCHAR file_path UK
        INT file_size
        VARCHAR mime_type
        TIMESTAMP uploaded_at
    }
```

## 5. Application architecture diagram

```mermaid
flowchart TD
    U[Visitor / Browser]
    UI[index.php + style.css]
    JS[script.js]
    P[photos.php]
    UP[upload.php]
    F[functions.php]
    C[config.php]
    DB[(MySQL: visitor_slideshow)]
    FS[(uploads/ image files)]

    U --> UI
    UI --> JS
    JS -->|GET photo list| P
    JS -->|POST visitor name, consent and photos| UP
    P --> F
    UP --> F
    F --> C
    F -->|PDO queries| DB
    UP -->|move uploaded image| FS
    UP -->|insert photo metadata| DB
    DB -->|photo paths and visitor names| P
    P -->|JSON response| JS
    JS -->|render slides| U
```

## 6. Main workflows

### Loading the slideshow

1. The visitor opens `index.php`.
2. The browser loads `style.css` and `script.js`.
3. JavaScript sends a GET request to `photos.php`.
4. `photos.php` queries the photos table joined with the visitors table.
5. The endpoint returns photo ID, file path and visitor name as JSON.
6. JavaScript builds the slideshow.
7. JavaScript requests the photo list again every 30 seconds.

### Uploading photos

1. The visitor opens the upload modal.
2. The visitor enters a name, selects photos and checks the public-display consent checkbox.
3. JavaScript performs frontend validation and sends a multipart POST request to `upload.php`.
4. PHP normalizes and validates the visitor name and consent.
5. PHP checks each file's upload status, size, extension, detected MIME type and image readability.
6. PHP creates or reuses the visitor record.
7. PHP saves accepted files in `uploads/` and inserts their metadata into MySQL within a transaction.
8. The endpoint returns a JSON response.
9. JavaScript refreshes the photo list and displays a success or error message.

## 7. Security and validation controls present in the code

- Visitor names are normalized and validated on the server.
- Uploads require an explicit consent value.
- Upload extensions and actual MIME types are checked.
- Image readability is checked using PHP image inspection.
- File size and number-of-files limits are applied.
- Stored filenames use random bytes to reduce collision and filename-guessing risk.
- Database operations use PDO prepared statements for inserted visitor/photo values.
- JSON responses set a content type, disable caching and set `X-Content-Type-Options: nosniff`.
- The uploads directory includes an `.htaccess` file intended to restrict directory listing, script execution and non-image access.

## 8. Scope and limitations

- The project is intended for local XAMPP use.
- Visitor identity is name-based and is not verified.
- There is no login, admin dashboard, moderation queue or photo deletion interface in the supplied code.
- The slideshow displays all photos returned by the database.
- The project does not currently load database credentials from `.env`; active settings are PHP constants in `config.php`.
