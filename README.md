# Cloud-Based Smart Clinic Management and Appointment Scheduling System
Stack: HTML, CSS, JavaScript, Bootstrap 5, PHP 8 (PDO), MySQL.

## Install (XAMPP / WAMP / LAMP)
1. Copy the `clinic` folder into `htdocs` (XAMPP) or `www` (WAMP).
2. Start Apache and MySQL.
3. Import the database: open phpMyAdmin > Import > choose `database/schema.sql`
   (or run `mysql -u root < database/schema.sql`). This creates `smart_clinic` with sample data.
4. Edit `config.php` if your MySQL user/password differ from root / empty.
5. Open http://localhost/clinic/

## Demo accounts (password: `password123`)
| Role | Email |
|---|---|
| Admin | admin@clinic.com |
| Doctor | amira@clinic.com |
| Receptionist | reception@clinic.com |
| Patient | mona@mail.com |

## Structure
- `index.php, doctors.php` public pages | `login/register/logout.php` authentication
- `dashboard.php` role dashboards (admin statistics) | `book.php, appointments.php` booking and status management
- `patients.php` patient records | `admin.php` doctor management
- `includes/` shared init, header, footer | `database/schema.sql` tables and sample data | `assets/style.css`

## Security
Passwords use `password_hash`; all queries are PDO prepared statements; output escaped with `htmlspecialchars`;
CSRF token on every POST; role checks on every page; session ID regenerated at login.

## Permissions
Patient: browse, book, cancel own. Doctor: own schedule, confirm/complete with notes, edit patient records.
Receptionist: add/delete patients, book for anyone, set any status. Admin: everything, statistics, manage doctors.
