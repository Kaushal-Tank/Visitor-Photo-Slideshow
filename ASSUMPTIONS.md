# Assumptions

This document records the assumptions used by the current Visitor Photo Slideshow implementation. The notes below are based on the supplied project source and SQL file.

## 1. Visitor identity

**Assumption:** A visitor is identified by their name; no account, password, email address or phone number is required.

**Implementation:** `normalizeVisitorName()` trims leading/trailing whitespace, collapses repeated whitespace and applies title case. The `visitors.visitor_name` column has a unique, case-insensitive collation. `findOrCreateVisitor()` reuses an existing visitor record when the normalized name already exists.

**Reason:** The assignment asks for the visitor's name and photos, and this keeps the workflow small and quick.

**Limitation:** Names are not guaranteed to be unique. Two different people with the same normalized name can share one visitor record and their photos will be associated with that record.

## 2. Visitor name format

**Assumption:** A valid name contains 2–100 characters and uses letters, combining marks, spaces, apostrophes, hyphens or dots.

**Implementation:** The server validates the normalized name in `validateVisitorName()`.

**Reason:** This prevents blank, extremely short, overly long or unexpected values from being accepted as visitor names.

## 3. Supported photo formats

**Assumption:** The application accepts JPG/JPEG, PNG and WEBP images only.

**Implementation:** The server checks the extension, detected MIME type and image readability. The frontend file input also advertises these formats.

**Reason:** These are common web image formats and are supported by modern browsers.

## 4. Photo size and count

**Assumption:** Each photo can be up to 5 MB, and one upload request can contain at most 10 photos.

**Implementation:** These limits are defined in `config.php` and checked by the upload helper / endpoint. The frontend also applies corresponding selection checks.

**Reason:** The limits keep the assignment manageable and reduce unusually large upload requests.

**Limitation:** PHP and Apache request limits (for example `upload_max_filesize` and `post_max_size`) can impose lower limits. The XAMPP PHP configuration must allow requests large enough for the selected files and multipart request overhead.

## 5. Photo storage

**Assumption:** Uploaded image files are stored locally in the project's `uploads/` directory, while photo metadata is stored in MySQL.

**Implementation:** `saveUploadedFile()` creates a date-prefixed random filename and moves the uploaded file into `uploads/`. The database stores the original display filename, relative URL path, size and MIME type.

**Reason:** Local file storage is straightforward for a local XAMPP assignment and avoids storing image binary data directly in MySQL.

**Limitation:** Moving the project folder or deleting its `uploads/` files can break image URLs stored in the database.

## 6. Returning visitors and previous photos

**Assumption:** A returning visitor who enters the same normalized name should reuse the existing visitor record. Their previous photos remain in the slideshow.

**Implementation:** The unique visitor-name key and `findOrCreateVisitor()` provide name-based reuse. `photos.php` retrieves photos joined to visitor names from the database.

**Reason:** This satisfies the assignment's returning-visitor requirement without introducing registration.

## 7. Slideshow behavior

**Assumption:** Each photo is displayed for 5 seconds, and the slideshow includes photos from every visitor.

**Implementation:** `script.js` defines a 5,000 ms slide duration. `photos.php` returns all photo rows ordered by upload time and photo ID. The JavaScript refreshes the list every 30 seconds and reloads it immediately after a successful upload.

**Reason:** A 5-second interval provides time to view each image while keeping the slideshow moving.

## 8. Public display and consent

**Assumption:** Photos uploaded through the application may be displayed publicly on the slideshow.

**Implementation:** The upload form contains a consent checkbox and `upload.php` rejects a request unless consent is submitted as `1`.

**Reason:** The assignment specifically identifies privacy and consent as design concerns.

**Limitation:** The application does not currently include a consent audit log, photo removal request workflow or administrator moderation tools. The project operator must explain the public display before visitors upload photos.

## 9. Concurrent uploads

**Assumption:** More than one visitor may upload at approximately the same time.

**Implementation:** Stored filenames include a date and cryptographically generated random value. Visitor creation uses a unique database key and an insert-on-duplicate-key operation. Photo metadata is inserted in a database transaction, and saved files are removed if the transaction fails.

**Reason:** This reduces filename collisions and duplicate visitor records during concurrent submissions.

## 10. Local execution

**Assumption:** The application runs locally through XAMPP and is not required to be deployed online.

**Implementation:** The database defaults in `config.php` use `localhost`, database `visitor_slideshow`, username `root` and an empty password.

**Reason:** This matches a common local XAMPP configuration.

**Limitation:** These credentials must be changed if the local MySQL setup uses a different account or password.

## 11. Environment configuration

**Assumption:** The current application uses PHP constants in `config.php`, rather than loading environment variables from a `.env` file.

**Implementation:** The active database connection reads `DB_HOST`, `DB_NAME`, `DB_USER` and `DB_PASS` constants from `config.php`. The separate `db.php` file is a commented PDO connection example and is not included by the active application flow.

**Reason:** This describes the supplied implementation without claiming that `.env` loading is already implemented.
