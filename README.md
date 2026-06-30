# 7LAK — Luxury barbershop (PHP + MySQL + Tailwind)

Full-stack site with Arabic/English (RTL/LTR), smart booking (no double booking, available slots), user auth, admin panel, and a Capacitor mobile wrapper.

## Quick start (XAMPP)

1. Start **Apache** and **MySQL** from the XAMPP control panel.
2. Copy the project to `htdocs/7lak` (or adjust `config/config.php` → `base_url`).
3. Edit `config/config.php` if your MySQL password is not empty (default XAMPP user `root` with empty password).
4. **Create the database (pick one):**
   - **Easiest:** open **`http://127.0.0.1/7lak/setup_database.php`** once (localhost only). It imports `database/schema.sql`, creates uploads, and seeds the admin user.
   - **Or:** in phpMyAdmin, import `database/schema.sql`, then open `http://localhost/7lak/install.php` for uploads + admin only.
5. Visit `http://localhost/7lak/` — register to book.

If you see **Unknown database 'barbershop_7lak'**, step 4 was not done yet.

**Default admin (after install):** `admin@7lak.local` / `Admin@7lak2025` — change the password in production.

## Security notes

- SQL: PDO prepared statements across APIs.
- XSS: `htmlspecialchars` in PHP views; admin settings use escaped output in the dashboard script.
- CSRF: token for POST APIs (`api/csrf.php`, `X-CSRF-Token` / `_csrf` body field).
- Uploads: `uploads/.htaccess` blocks PHP execution.

Harden further with HTTPS, `session.cookie_secure`, rate limiting, and removing `install.php` after setup.

## REST API (relative to `base_url`)

| Endpoint | Method | Role |
|----------|--------|------|
| `api/csrf.php` | GET | CSRF token |
| `api/auth.php` | GET `?action=me`, POST login/register/logout | mixed |
| `api/services.php` | GET | public |
| `api/barbers.php` | GET | public |
| `api/settings_public.php` | GET | public |
| `api/slots.php` | GET `?barber_id=&service_id=&date=` | public |
| `api/bookings.php` | GET, POST | user |
| `api/reviews.php` | GET, POST | public / user |
| `api/admin/*.php` | GET/POST | admin |

## Mobile app (APK / iOS)

See `mobile/README.md`: Capacitor wraps the site; configure `server.url`, run `npx cap sync`, then build in Android Studio or Xcode. Production download links are **your** hosted APK URL and **your** App Store Connect TestFlight link after you publish.
