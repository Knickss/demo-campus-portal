# Demo Campus Portal

> This repository is a sanitized portfolio version of a project developed for the **Information Assurance and Security 1** course. The original school branding was replaced, and credentials, uploaded photos, and personal records were removed. Screenshots and sample records use fictional data.

Demo Campus Portal is a PHP and MariaDB school portal for a fictional campus. It brings together separate workspaces for students, faculty, and administrators in one web application.

## Screenshots

### Sign-in and admin verification

![Demo Campus Portal sign-in](docs/screenshots/sign-in.png)

![Admin email verification](docs/screenshots/admin-verification.png)

### Administrator

![Administrator dashboard](docs/screenshots/admin-dashboard.png)

![User management with demo accounts](docs/screenshots/admin-users.png)

### Faculty

![Faculty dashboard](docs/screenshots/faculty-dashboard.png)

![Faculty gradebook](docs/screenshots/faculty-grades.png)

### Student

![Student dashboard](docs/screenshots/student-dashboard.png)

![Student grades](docs/screenshots/student-grades.png)

## Run locally

Use PHP 8.4 with `mysqli` and `mbstring` enabled, MariaDB 11.4, and Mailpit. Run the commands from the repository root. The setup was verified on Windows with PHP 8.4.28, MariaDB 11.4.10, and Mailpit 1.35.0.

1. Start MariaDB. Open `mariadb -u root -p`, then create the demo database and import its schema. Replace `your-local-db-password` with a password for this local database account.

   ```sql
   CREATE DATABASE demo_campus CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   CREATE USER 'demo_campus'@'127.0.0.1' IDENTIFIED BY 'your-local-db-password';
   GRANT ALL PRIVILEGES ON demo_campus.* TO 'demo_campus'@'127.0.0.1';
   USE demo_campus;
   SOURCE database/schema.sql;
   ```

2. Copy `.env.example` to `.env` and set `DB_PASSWORD` to the password from step 1. Run the seed once. It prints a newly generated password shared by the local demo accounts.

   ```sh
   php database/seed.php
   ```

3. Start Mailpit and PHP in separate terminals.

   ```sh
   mailpit --listen 127.0.0.1:8025 --smtp 127.0.0.1:1025
   ```

   ```sh
   php -S 127.0.0.1:8080 dev-router.php
   ```

4. Open [the portal](http://127.0.0.1:8080) and sign in as `demo.student`, `demo.faculty`, or `demo.admin` with the generated password. For the admin account, open [the local Mailpit inbox](http://127.0.0.1:8025) to retrieve the verification code.

PHPMailer is bundled with its [LGPL 2.1 license](phpmailer/LICENSE).
