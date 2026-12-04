# Scamlytics – Development Log

This log records actual milestones, implementation changes, and verification tests performed during Milestone 1.

## 2026-12-04 – Milestone 1: Foundation, Layout, Scanners, and Validation

### Session 1: Repository & Project Foundation
- **Git Setup:** Initialized local Git repository in `guddi` and configured remote `origin` (`https://github.com/shrutidoifode5163-bit/project.git`).
- **Initial Setup (`5e3ee8d`):** Created `.gitignore` (ignoring generated `*.sqlite` database files and `logs/*.log`) and `README.md`.
- **Directory Structure (`d0e3802`):** Added folders `assets/css/`, `assets/js/`, `config/`, `database/`, `includes/`, `logs/`, `pages/`, and `scripts/`.
- **PHP Environment (`347fa63`):** Added `config/app.php` (constants, timezone `Asia/Kolkata`, `display_errors=0`, error log path) and `includes/error_handler.php` (custom error/exception handlers logging to `logs/app.log`).

### Session 2: SQLite Database Configuration
- **Database Connection (`12772ba`):** Created `config/db.php` with `get_db_connection()` using `PDO('sqlite:...')` and `get_db_status()` for runtime inspection.
- **Schema & Initialization (`c04f971`):** Created `database/schema.sql` (`scans`, `scam_keywords`, `app_info` tables) and `database/init_db.php`.
- **Verification:** Ran `php database/init_db.php` using PHP 8.3.37 (NTS x64 with `pdo_sqlite` enabled). Database created at `database/scamlytics.sqlite` with SQLite 3.54.1.

### Session 3: Common Layout, Branding & Core Screens
- **Layout & Navigation (`778c5bc`):** Added `includes/helpers.php`, `includes/header.php`, `includes/nav.php` (5-tab bottom navigation bar), and `includes/footer.php`.
- **Styling (`5252f72`):** Created `assets/css/style.css` using a blue (`#1d4ed8`), white, and light grey (`#f3f5f8`) theme with simple cards and mobile-first spacing.
- **Dashboard (`acee452`):** Created `index.php` front controller and `pages/dashboard.php` with quick-launch cards and live SQLite status/count.
- **About & History Placeholder (`aae29e4`, `b812abf`):** Added `pages/about.php` and a clearly labeled `pages/history.php` placeholder for Milestone 2.

### Session 4: Scanner Screens, Validation & Testing
- **Input Validation (`e455ed3`):** Added `includes/validator.php` with server-side validation for Message, URL, and Offer inputs plus shared feedback rendering.
- **Scanner Pages (`20c87db`, `6e37ac4`, `bf6cb1b`):** Built `pages/message_scanner.php`, `pages/url_scanner.php`, and `pages/offer_scanner.php` with Milestone 1 validation feedback (no fake scan results).
- **Client JS & Responsive Polish (`3bf3c39`, `5b9acb0`):** Added client-side validation and Clear button handlers in `assets/js/app.js`, and added `@media (max-width: 420px)` rules in `assets/css/style.css`.
- **Testing (`fdc65ac`):**
  - Ran `php -l` across all 17 `.php` files: 0 syntax errors.
  - Ran `node --check assets/js/app.js`: passed with exit code 0.
  - Ran `php scripts/test_db.php`: connected to SQLite 3.54.1 and verified `app_info`, `scam_keywords`, and `scans` tables.
  - Started `php -S 127.0.0.1:8765` and verified HTTP 200 responses for all GET routes (`dashboard`, `message`, `url`, `offer`, `history`, `about`, `unknown`), static assets (`style.css`, `app.js`), and POST validation (valid & invalid cases) for Message, URL, and Offer forms. Checked `logs/` directory: no PHP errors logged.
