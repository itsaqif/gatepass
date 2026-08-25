# GatePass Vision — PHP/MySQL OCR Tracker

A responsive, mobile-first demo for capturing gate-pass slips, extracting key values, saving them to MySQL and managing them from a dashboard.

## Features
- Mobile camera capture using `<input type="file" capture="environment">` and desktop image upload.
- Server-side OCR integration with Tesseract when installed.
- Extracts/recommends values for Gate Pass Number, PO Number, Number of Suits and Number of Meters.
- Human review/edit step before saving.
- MySQL storage using PDO prepared statements.
- Dashboard analytics: total passes, suits, meters and today's scans.
- Search, edit and delete records.
- AJAX scan and save actions.
- Responsive UI suitable for mobile phones.

## Run locally with XAMPP
1. Install XAMPP and start **Apache** + **MySQL**.
2. Copy this folder to `C:\xampp\htdocs\gatepass_system`.
3. Open phpMyAdmin and import `database/schema.sql`.
4. Check `config/config.php` (default XAMPP root user has a blank password).
5. Open `http://localhost/gatepass_system/`.

## OCR
The PHP backend automatically checks whether the `tesseract` executable exists on the server. If it does, uploaded images are OCR'd and basic label/value patterns are extracted. If it is not installed, the image still uploads and the user can enter/review the fields manually.

For production, a dedicated OCR service/API or a server with Tesseract installed is recommended because gate-pass layouts and image quality vary.

## GitHub / hosting note
GitHub Pages can host only static frontend files; it cannot execute PHP or provide MySQL. Put this project in a GitHub repository for source control, but run the PHP/MySQL application on XAMPP for a client demo or on a PHP/MySQL host (e.g. Hostinger/cPanel/VPS) for live use.

## Security checklist before production
- Add authentication/authorization.
- Add CSRF protection to mutating requests.
- Store uploads outside the public web root or serve them through an authenticated endpoint.
- Add stricter MIME/image validation and image dimension limits.
- Disable script execution inside the uploads directory.
- Add rate limiting and audit logging.
- Use HTTPS.
- Use a non-root MySQL user with a strong password.
- Consider soft-delete instead of immediate delete.
