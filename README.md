# Barangay e-Log System

A PHP 8.2 + MySQL 8.0 web application for digitizing barangay hall operations — citizen appointments, walk-in kiosk queuing, official duty rosters, presence tracking, announcements, and audit logging — containerized with Docker Compose and refactored to use the **Singleton Design Pattern** for database connection management.

---

## 1. Project Overview

The **Barangay e-Log System** replaces manual barangay logbooks with a dual-portal web application:

- **Citizen Portal (`public/`)**: Citizens register with their Barangay ID (CIN), log in, manage their profile and photo, view announcements and currently present officials, book appointments, and track history.
- **Admin & Official Portal (`admin/`)**: Barangay officials and administrators manage appointments (approve, decline, reschedule, complete), walk-in queues, availability slots, citizen verification/bans/password resets, official accounts, duty rosters, attendance check-in/out, announcements, and audit logs.

---

## 2. System Features

### Citizen Module

- Homepage with active announcements and real-time present officials
- Citizen registration with password hashing (`password_hash()`)
- Citizen login (`password_verify()`) and logout
- Citizen dashboard, profile management, and secure profile picture upload
- Appointment creation (date/slot availability checks) and appointment history
- Walk-in kiosk mode (`public/walkin.php`)

### Admin & Official Module

- Role-based access control (`admin`, `official`, `secretary`, `sk_official`, `captain`)
- Analytics dashboard (appointment counts, official performance, processing time)
- Appointment management (approve, decline, reschedule, complete, queue numbering)
- Availability management (`admin/appointment_availability.php`)
- Citizen management (verify, unverify, ban, unban, temporary password reset)
- Official account management (`admin/officials.php`, restricted to `admin` role)
- Duty roster & official check-in/check-out presence tracking
- Announcement publishing with image uploads and auto-expiration
- Audit log viewer (`admin/audit_logs.php`)

---

## 3. Technologies Used

| Layer                   | Technology                                                    |
| :---------------------- | :------------------------------------------------------------ |
| **Backend**             | PHP 8.2 (Apache `mod_php`), MySQLi (`mysqlnd`), GD extension  |
| **Database**            | MySQL 8.0 (`utf8mb4` / `InnoDB`)                              |
| **Frontend**            | HTML5, CSS3, Bootstrap 5 (local), Bootstrap Icons, Vanilla JS |
| **Containerization**    | Docker, Docker Compose (v2)                                   |
| **DB Admin (Optional)** | phpMyAdmin                                                    |
| **Design Pattern**      | Singleton (`inc/Database.php`)                                |

---

## 4. Project Structure

```text
Barangay-e-Log/
├── admin/                  # Admin & official portal pages
├── docker/
│   └── php/
│       └── custom.ini      # Custom PHP upload, error, and session settings
├── inc/
│   ├── auth.php            # Session management, login, and RBAC guards
│   ├── config.php          # Environment-based DB & BASE_URL configuration
│   ├── Database.php        # Singleton Database class
│   ├── db.php              # db_connect() compatibility wrapper
│   ├── footer.php          # Shared HTML footer & theme/splash scripts
│   ├── functions.php       # URL helpers, audit_log(), esc(), handle_image_upload()
│   ├── header.php          # Shared navbar & asset links
│   ├── session.php         # Centralized secure session initialization
│   └── setup_admin.php     # CLI-only one-time initial admin creation script
├── public/
│   ├── assets/             # Bootstrap CSS/JS, main.css, logo, announcement images
│   └── uploads/profiles/   # Citizen & admin profile pictures
├── .dockerignore
├── .env.example            # Template for environment variables
├── .gitignore
├── .htaccess               # Blocks direct HTTP access to internal files
├── Dockerfile              # PHP 8.2 + Apache image definition
├── docker-compose.yml      # Multi-service orchestration (web, db, phpmyadmin)
├── index.php               # Root redirect to public/index.php
├── README.md
└── schema.sql              # MySQL 8.0 database schema
```

---

## 5. Prerequisites

- [Docker Desktop](https://www.docker.com/products/docker-desktop/) (includes Docker Engine and Docker Compose v2)
- Git (to clone the repository)
- _(Optional for non-Docker local dev)_ XAMPP / Apache + PHP 8.2 + MySQL 8.0

---

## 6. Environment Variable Configuration

Copy `.env.example` to `.env` before starting the containers:

```bash
cp .env.example .env
```

> **Important:** `DB_NAME`, `DB_USER`, `DB_PASS`, and `MYSQL_ROOT_PASSWORD` are **required** in `.env` and have **no default passwords** in `docker-compose.yml`. Replace every `REPLACE_WITH_` placeholder in `.env` before starting Docker Compose. A preflight check in the `web` container will refuse to start if any required credential is empty or still uses a `REPLACE_WITH_` placeholder. Never commit `.env` to Git.

| Variable              | Description                                                           | Requirement / Setting                                             |
| :-------------------- | :-------------------------------------------------------------------- | :---------------------------------------------------------------- |
| `DB_HOST`             | Database service hostname                                             | Set to `db` in `docker-compose.yml` (`localhost` for XAMPP)       |
| `DB_PORT`             | MySQL port                                                            | `3306` in `docker-compose.yml`                                    |
| `DB_NAME`             | Database name                                                         | **Required in `.env`** (e.g., `elog_barangay`)                    |
| `DB_USER`             | Application MySQL user                                                | **Required in `.env`** (e.g., `elog_user`)                        |
| `DB_PASS`             | Application MySQL password                                            | **Required in `.env`** — must replace `REPLACE_WITH_` placeholder |
| `MYSQL_ROOT_PASSWORD` | MySQL root password                                                   | **Required in `.env`** — must replace `REPLACE_WITH_` placeholder |
| `BASE_URL`            | Empty (`""`) for Docker root, or `/elog_barangay` for XAMPP subfolder | Optional (`""` default in Compose)                                |

---

## 7. Docker Installation Requirements

Ensure Docker and Docker Compose v2 are installed and running:

```bash
docker --version
docker compose version
```

---

## 8. How to Build and Run the Project

1. **Clone the repository and checkout the `docker-containerization` branch:**
   ```bash
   git clone https://github.com/mkparan/Barangay-e-Log.git
   cd Barangay-e-Log
   git checkout docker-containerization
   ```
2. **Create `.env` from `.env.example`:**
   ```bash
   cp .env.example .env
   ```
3. **Edit `.env`:**
   Open `.env` and replace every `REPLACE_WITH_` placeholder (`DB_PASS`, `MYSQL_ROOT_PASSWORD`, and optionally `ADMIN_PASSWORD`) with strong, unique passwords.
4. **Validate the Docker Compose configuration:**
   ```bash
   docker compose config
   ```
5. **Build and start the containers:**
   ```bash
   docker compose up --build -d
   ```
6. **Verify running containers and health status:**
   ```bash
   docker compose ps
   ```
7. **Initialize the default admin account (first-time setup only):**
   `inc/setup_admin.php` is CLI-only (HTTP requests return `403 Forbidden`), requires `ADMIN_PASSWORD` (minimum 12 characters), never prints the password, and skips if an admin already exists:
   ```bash
   docker compose exec -e ADMIN_PASSWORD="YourStrongAdminPassword123!" web php /var/www/html/inc/setup_admin.php
   ```

---

## 9. How to Access the Application

- **Citizen Portal:** http://localhost:8080/
- **Citizen Login:** http://localhost:8080/public/login.php
- **Citizen Registration:** http://localhost:8080/public/register.php
- **Walk-in Kiosk:** http://localhost:8080/public/walkin.php
- **Admin / Official Login:** http://localhost:8080/admin/login.php
- **phpMyAdmin (Localhost only):** http://127.0.0.1:8081/

---

## 10. How to View Container Logs

```bash
# All services
docker compose logs -f

# Web (PHP + Apache) logs only
docker compose logs -f web

# Database (MySQL 8.0) logs only
docker compose logs -f db
```

---

## 11. How to Stop and Restart Containers

```bash
# Stop containers without removing them
docker compose stop

# Start stopped containers
docker compose start

# Stop and remove containers & network (preserves database & upload volumes)
docker compose down
```

---

## 12. How Database & Upload Persistence Works

- **MySQL Data (`db_data` volume):** Mounted at `/var/lib/mysql`. On first boot, MySQL 8.0 executes `schema.sql` from `/docker-entrypoint-initdb.d/01-schema.sql`. On subsequent restarts or `docker compose down` + `docker compose up -d`, existing data is preserved and `schema.sql` is **not** re-run.
- **Uploaded Files (`uploads_profiles` and `uploads_announcements` volumes):** Mounted at `/var/www/html/public/uploads/profiles` and `/var/www/html/public/assets/images/announcements` so profile pictures and announcement images survive container recreation. On first volume creation, Docker seeds each volume with the existing files in that directory from the image; subsequent image rebuilds will not overwrite an existing volume's contents. Static assets such as `public/assets/images/logo.png` live outside the volume mounts and are never masked.

---

## 13. How to Reset the Development Environment Safely

Only run `-v` when you intentionally want to wipe all database records and uploaded files and start from a clean schema:

```bash
docker compose down -v
docker compose up --build -d
```

---

## 14. Singleton Design Pattern Implementation (IT 120)

### Overview

The `Database` class (`inc/Database.php`) implements the **Singleton Design Pattern** to centralize MySQLi connection management:

- **Private static `$instance`**: Holds the single `Database` instance for the current PHP request.
- **Private `__construct()`**: Opens the MySQLi connection using environment-configured constants (`DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME`, `DB_PORT`) and sets `utf8mb4` charset. Errors are logged via `error_log()` without leaking credentials.
- **Private `__clone()` & `__wakeup()`**: Prevents duplicating the instance.
- **Public static `getInstance()`**: Lazily creates and returns the single `Database` instance.
- **Compatibility Wrapper (`inc/db.php`)**: `db_connect()` calls `Database::getInstance()->getConnection()` so existing modules continue working without refactoring every query.

> **Note on PHP Lifecycle:** In PHP's shared-nothing architecture, a Singleton instance lives for the duration of a single HTTP request and is not shared across separate concurrent PHP requests.

### Singleton Class Diagram

```mermaid
classDiagram
    class Database {
        -static Database|null $instance
        -mysqli $connection
        -__construct()
        -__clone()
        +__wakeup()
        +static getInstance() Database
        +getConnection() mysqli
    }
    class db_connect {
        <<compatibility wrapper>>
        +db_connect() mysqli
    }
    class PublicModules {
        <<public/*.php>>
    }
    class AdminModules {
        <<admin/*.php>>
    }
    db_connect --> Database : calls getInstance()
    PublicModules --> db_connect : uses
    AdminModules --> db_connect : uses
```

### Code Snippet (`inc/Database.php`)

```php
class Database
{
    private static ?Database $instance = null;
    private mysqli $connection;

    private function __construct()
    {
        mysqli_report(MYSQLI_REPORT_OFF);
        $mysqli = @new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);
        if ($mysqli->connect_errno) {
            error_log('Database connection failed [' . $mysqli->connect_errno . ']: ' . $mysqli->connect_error);
            http_response_code(503);
            die('Service temporarily unavailable. Please try again later.');
        }
        $mysqli->set_charset('utf8mb4');
        $this->connection = $mysqli;
    }

    public static function getInstance(): Database
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function getConnection(): mysqli
    {
        return $this->connection;
    }
}
```

---

## 15. Docker Architecture Diagram

```mermaid
flowchart LR
    User["Browser (localhost:8080)"] --> Web["web (php:8.2-apache)"]
    AdminUser["Browser (127.0.0.1:8081)"] --> PMA["phpmyadmin"]
    subgraph elog_network ["Docker Bridge Network: elog_network"]
        Web -->|"MySQLi (db:3306)"| DB["db (mysql:8.0)"]
        PMA -->|"db:3306"| DB
    end
    Web --- VolProfiles[("uploads_profiles")]
    Web --- VolAnn[("uploads_announcements")]
    DB --- VolDB[("db_data")]
```

---

## 16. Database Architecture

The MySQL 8.0 database (`elog_barangay`, `utf8mb4`, `InnoDB`) contains 10 core tables with foreign key constraints:

- `users` (officials/admins)
- `citizens` (CIN-based citizen accounts with `password_hash`, `is_verified`, `is_active`, `profile_picture`)
- `announcements` (with `image`, `is_published`, `publish_at`, `expire_at`, FK `posted_by -> users`)
- `duty_roster` (FK `official_id -> users`)
- `presence` (check-in/out logs, FK `official_id -> users`)
- `appointment_availability` (daily morning/afternoon slot capacities, FK `created_by -> users`)
- `appointments` (citizen & walk-in appointments, FKs `citizen_id -> citizens`, `official_id -> users`, `processed_by -> users`)
- `transactions` (logbook entries, FKs `appointment_id -> appointments`, `citizen_id -> citizens`, `processed_by -> users`)
- `documents` (FKs `transaction_id -> transactions`, `citizen_id -> citizens`)
- `audit_logs` (FK `user_id -> users`)

---

## 17. Troubleshooting

- **Port `8080` already in use:** Change `"8080:80"` in `docker-compose.yml` to another port (e.g., `"8088:80"`).
- **`web` fails to connect to `db` on first boot:** Wait 20–30 seconds for `db` healthcheck (`mysqladmin ping`) to become healthy; `docker compose ps` shows `(healthy)`.
- **Permission denied on uploads:** Check volume ownership inside the container: `docker compose exec web chown -R www-data:www-data /var/www/html/public/uploads /var/www/html/public/assets/images/announcements`.
- **Legacy citizen account cannot log in:** Accounts with empty `password_hash` are blocked from passwordless login. Have an admin reset the citizen's password in **Manage Citizens** (`admin/citizens.php`).

---
