# Manual Test Plan

## Test environment

- Application: Visitor Photo Slideshow
- Server: XAMPP / Apache
- Database: MySQL database `visitor_slideshow`
- Browser: Record the browser and version used during testing.
- Test data: Use non-sensitive sample images.

**Important:** The status and actual-result fields below are intentionally left as `Not Tested`. Run each test against the local application and update the results honestly.

## Test cases

| ID | Test scenario | Test input / steps | Expected result | Actual result | Status |
|---|---|---|---|---|---|
| TC-01 | Open application | Start Apache and MySQL; open the local project URL. | Main slideshow screen loads without a PHP error. | To be recorded after execution. | Not Tested |
| TC-02 | Empty slideshow | Use a clean database with no photo rows; open the application. | The empty-state message is shown and slideshow controls are hidden. | To be recorded after execution. | Not Tested |
| TC-03 | New visitor upload | Enter a new valid name, select one valid image, accept consent and upload. | A visitor record and photo record are created; image is saved; success feedback appears. | To be recorded after execution. | Not Tested |
| TC-04 | Returning visitor | Upload another image using the same name, including a different letter case. | Existing visitor record is reused; a second photo is associated with that visitor. | To be recorded after execution. | Not Tested |
| TC-05 | Name whitespace normalization | Submit a name with leading/trailing and repeated internal spaces. | The name is normalized before matching/saving. | To be recorded after execution. | Not Tested |
| TC-06 | Too-short visitor name | Submit a one-character name. | Server rejects the request with a validation response. | To be recorded after execution. | Not Tested |
| TC-07 | Empty visitor name | Submit without a name. | Server rejects the request with a validation response. | To be recorded after execution. | Not Tested |
| TC-08 | Multiple valid photos | Select 2–3 supported images, accept consent and upload. | Valid images are saved and each gets a photo database record. | To be recorded after execution. | Not Tested |
| TC-09 | Unsupported file type | Attempt to upload a PDF or text file. | File is rejected and is not added to the slideshow. | To be recorded after execution. | Not Tested |
| TC-10 | File extension / MIME mismatch | Rename a non-image file with a `.jpg` extension and upload it. | Server rejects it because the detected content is not the permitted image MIME type / readable image. | To be recorded after execution. | Not Tested |
| TC-11 | File over 5 MB | Select a supported image larger than 5 MB. | The file is rejected by validation. | To be recorded after execution. | Not Tested |
| TC-12 | More than 10 photos | Attempt to upload 11 photos in one request. | The request is rejected because it exceeds the per-request file count. | To be recorded after execution. | Not Tested |
| TC-13 | Missing consent | Enter a valid name and select a photo, but leave consent unchecked. | Upload is rejected and no photo is added. | To be recorded after execution. | Not Tested |
| TC-14 | Preview and remove selection | Select multiple images, then remove one preview before uploading. | Removed image is not included in the upload request. | To be recorded after execution. | Not Tested |
| TC-15 | Automatic slideshow | Add at least two photos and wait. | The slideshow advances automatically at approximately 5-second intervals. | To be recorded after execution. | Not Tested |
| TC-16 | Previous / next controls | Use the previous and next buttons with at least two photos. | The displayed slide changes in the selected direction. | To be recorded after execution. | Not Tested |
| TC-17 | Play / pause control | Pause the slideshow, wait, then resume. | Slide progression stops while paused and resumes when played. | To be recorded after execution. | Not Tested |
| TC-18 | Previous visitor photos | Upload photos for one visitor, reload the page, and inspect the slideshow. | Previously saved photos are still returned and displayed. | To be recorded after execution. | Not Tested |
| TC-19 | New photo refresh | Keep the slideshow open in one browser and upload from another browser/window. | The open slideshow should receive the new photo on its next 30-second refresh. | To be recorded after execution. | Not Tested |
| TC-20 | Database unavailable | Stop MySQL and request the slideshow or submit an upload. | Application returns a controlled error response rather than exposing a database stack trace. | To be recorded after execution. | Not Tested |

## Execution record

Fill this section after testing:

- Date tested:
- Tester:
- Operating system:
- PHP version:
- MySQL version:
- Browser and version:

## Test summary

- Total test cases: 20
- Passed: To be counted after execution
- Failed: To be counted after execution
- Not tested: 20 initially

Do not report a test as passed until it has been executed and its actual result has been checked.
