# Visitor Photo Slideshow – Project Requirements

## 1. Database Structure and SQL File

### Role
You are an experienced MySQL database designer specializing in simple and well-structured relational databases for PHP applications.

### Objective
Design the database structure and create a complete SQL file for a Visitor Photo Slideshow application.

### Context
The application allows visitors to enter their name and upload photos. Uploaded photos automatically appear in a public slideshow. When a visitor returns, their previously uploaded photos must also be included in the slideshow.

**Technology:**
- MySQL
- phpMyAdmin
- Local XAMPP environment
- Core PHP (Vanilla PHP)

### Requirements

#### 1.1 Database Structure
- Create a database named `visitor_slideshow`.
- Create a `visitors` table with a unique visitor ID and visitor name.
- Create a `photos` table with a unique photo ID and the associated visitor ID.
- Store photo information such as:
  - Filename
  - File path
  - File size
  - MIME type
  - Upload date
- Establish a proper relationship between visitors and photos using foreign keys.
- Support multiple photos for one visitor.
- Avoid unnecessary tables and complicated database structures.

#### 1.2 Returning Visitors
- Identify visitors using their names.
- When someone enters an existing visitor name, reuse their existing visitor ID.
- Avoid duplicate visitor records caused by different letter cases or unnecessary spaces.
- Choose appropriate constraints and indexes.

#### 1.3 Data Types
- Use suitable MySQL data types.
- Use `AUTO_INCREMENT` for primary keys where appropriate.
- Include timestamps where necessary.
- Use appropriate foreign key constraints.

### Output Requirements
- Create an actual file named `visitor_slideshow.sql`.
- Include `CREATE DATABASE` and `USE` statements.
- Include all `CREATE TABLE` statements.
- Include primary keys, foreign keys, indexes, and constraints.
- Ensure the SQL file can be imported or executed directly through phpMyAdmin.
- Provide a brief explanation of the tables and their relationships.

---

## 2. Frontend UI Development

### Role
You are a frontend developer focused on modern, accessible, responsive, and visually attractive web interfaces.

### Objective
Build a complete and interactive frontend UI for a Visitor Photo Slideshow application.

### Context
This is a small visitor photo-sharing application built using Vanilla PHP, HTML, CSS, and JavaScript.

Visitors can enter their name and upload multiple photos. All uploaded photos appear in a public slideshow.

### Design Requirements

#### 2.1 Main Slideshow Screen
- Make the slideshow the main focus of the application.
- Display photos in a large, attractive viewing area.
- Automatically change photos after a fixed duration of 5 seconds.
- Add smooth fade and zoom transitions.
- Include subtle slide indicators.
- Add suitable previous, next, and play/pause controls.
- Make the slideshow visually appealing on a computer or smart TV.
- Handle the empty slideshow state with an attractive placeholder design.

#### 2.2 Add Photo Button
- Add a clearly visible `+` button in the top-right corner.
- Clicking the button should open an attractive modal or upload panel.
- Include a visitor name field.
- Allow visitors to select multiple photos.
- Show selected photo previews before uploading.
- Include upload and cancel buttons.
- Add an option to remove selected photos before uploading.

#### 2.3 Visual Design
- Use a modern and clean design.
- Apply a consistent colour palette and typography.
- Add smooth hover effects and micro-animations.
- Add attractive modal transitions.
- Make the interface responsive.
- Avoid unnecessary elements and overcrowded layouts.

#### 2.4 User Experience
- Show upload progress or loading feedback.
- Display appropriate success and error messages.
- Provide clear validation feedback.
- Make navigation and controls easy to understand.
- Include a consent checkbox informing visitors that their uploaded photos will be publicly displayed.

### Technical Requirements
- Use Vanilla HTML, CSS, and JavaScript.
- Use PHP only where required for rendering the interface.
- Do not use React, Bootstrap, Tailwind, or other frontend frameworks.
- Keep CSS and JavaScript organized.
- Use understandable and maintainable code.

### Output Requirements
- Create the necessary frontend project code files.
- Keep the file structure simple.
- Use sample images or placeholder data for the slideshow.
- Ensure all frontend interactions work without requiring a database.

**Important:** Focus only on frontend design and interactions.

Do not implement:
- Database connections
- SQL queries
- Actual file upload processing
- Backend functionality

---

## 3. Backend Development

### Role
You are an experienced PHP backend developer specializing in secure and maintainable Vanilla PHP applications.

### Objective
Implement the backend functionality for a Visitor Photo Slideshow application.

### Context
The application uses:

- Core PHP (Vanilla PHP)
- MySQL
- HTML, CSS, and JavaScript
- Local XAMPP environment

The application allows visitors to enter their name and upload multiple photos. Uploaded photos appear in a public slideshow.

The database contains:
- `visitors` table
- `photos` table

### Functional Requirements

#### 3.1 Visitor Management
- Accept the visitor's name.
- Validate the visitor's name.
- Normalize names by trimming unnecessary spaces and handling letter case consistently.
- Check whether the visitor already exists.
- If the visitor exists, reuse their visitor ID.
- Otherwise, create a new visitor record.
- Do not require login or registration.

#### 3.2 Photo Upload
- Allow visitors to upload multiple photos.
- Accept JPEG, JPG, PNG, and WEBP images.
- Validate file extensions and actual MIME types.
- Set a maximum file size of 5 MB per photo.
- Generate unique filenames to prevent overwriting.
- Store uploaded files in an appropriate uploads directory.
- Save photo information in the database.
- Handle failed uploads properly.
- Prevent unauthorized execution of uploaded files.

#### 3.3 Slideshow Functionality
- Retrieve uploaded photos from the database.
- Include photos from all visitors.
- Include previously uploaded photos.
- Make newly uploaded photos available immediately after successful upload.
- Provide the photo information required by the frontend.
- Allow the frontend to refresh the photo list without reloading the entire page.

#### 3.4 Privacy and Consent
- Require visitors to accept a consent checkbox before uploading.
- Clearly inform visitors that uploaded photos will be publicly displayed.
- Do not expose unnecessary visitor information.

#### 3.5 Multiple Upload Handling
- Handle multiple visitors uploading photos simultaneously.
- Prevent filename conflicts.
- Handle partial upload failures without corrupting existing records.
- Use appropriate database transactions and error handling where necessary.

### Technical Requirements
- Use Vanilla PHP only.
- Use PDO prepared statements.
- Validate all user input on the server.
- Keep database operations separate from presentation logic.
- Return understandable success and error responses.
- Use reusable PHP functions where appropriate.
- Keep the implementation simple and suitable for a small college assignment.

### Output Requirements
- Create the necessary backend PHP files.
- Follow the existing project structure.
- Implement actual working backend functionality.
- Explain which files are created and their purpose.

**Important:**
- Use the existing database structure.
- Do not redesign the frontend.
- Do not modify database tables without a strong technical reason.
- Do not create GitHub documentation or unnecessary project files.

---

## 4. Database Connection Configuration

### Role
You are an experienced PHP developer specializing in MySQL database integration using PDO.

### Objective
Prepare a simple and reusable MySQL database connection for a Vanilla PHP application.

### Context
The project is a Visitor Photo Slideshow application.

**Technology:**
- Core PHP
- MySQL
- phpMyAdmin
- XAMPP local server

**Database Configuration:**

| Configuration | Value |
|---|---|
| Host | `localhost` |
| Database Name | `visitor_slideshow` |
| Username | `root` |
| Password | Empty by default in a standard local XAMPP setup |

### Requirements

#### 4.1 Database Connection File
- Create a reusable database connection file named `config/db.php`.
- Use PHP PDO for database connectivity.
- Keep host, database name, username, and password in clearly identifiable variables.

#### 4.2 PDO Configuration
- Configure PDO to use exception-based error handling.
- Configure PDO to return associative arrays by default.
- Use `utf8mb4` character encoding.
- Handle connection errors properly.

#### 4.3 Special Instruction: Commented Connection Code

For the initial development stage, I do not want the database connection to execute automatically.

- Write the complete working PDO connection code inside a PHP block comment.
- Keep all configuration values clearly visible.
- Add a short instruction explaining exactly which comments must be removed when database integration is required.
- Make it possible to activate the connection without rewriting the code.
- Do not include real credentials beyond the local development placeholders specified above.

#### 4.4 Integration Requirements
- Make the connection reusable by other PHP files through `require_once`.
- Keep the connection variable name consistent, preferably `$pdo`.
- Avoid creating multiple database connections unnecessarily.

### Output Requirements
- Create only `config/db.php`.
- Provide a short explanation of how to activate the connection later.

**Important:** Do not create database tables, SQL queries, frontend code, backend functionality, or additional database connection files.

---

## 5. Final Task Scope and Instructions

**Important: Only work on the database structure and SQL file.**

Do not create or modify:
- PHP files
- HTML files
- CSS files
- JavaScript files
- Backend functionality
- Database connection code

The final deliverable should focus exclusively on the MySQL database structure and the `visitor_slideshow.sql` file.
