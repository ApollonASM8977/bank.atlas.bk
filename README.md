# Atlas Money 🏦

![PHP](https://img.shields.io/badge/PHP-8.x-777BB4?style=flat-square&logo=php)
![MySQL](https://img.shields.io/badge/MySQL-8.x-4479A1?style=flat-square&logo=mysql)
![License](https://img.shields.io/badge/License-All%20Rights%20Reserved-red?style=flat-square)

> Atlas Money — a mobile money web application inspired by wave/orange money.  
> Users can create accounts, send money to other users, view transaction history, and manage their balance.  
> Admin panel for fee management and user overview.

![Atlas Money — demo: login, send money, transaction history and admin panel](atlas.gif)

---

## Features

- 🔐 **Authentication** — Login with phone number + password, session management
- 🛡️ **Brute-force protection** — Account lockout after 3 failed attempts (1-hour suspension), counted in the database per account
- 📝 **Registration** — New account creation with duplicate phone/email detection
- 💸 **Send Money** — Transfer funds to any registered phone number
- 💰 **Transaction Fees** — 1% fee per transaction, credited to admin account
- 📊 **Transaction History** — Full history with sender/receiver details and transaction IDs
- 🔑 **Forgot Password** — Reset through an Atlas Money agent after an identity check (no unverified online reset)
- 🛠️ **Admin Panel** — Fee management and user overview
- 📞 **Assistance** — Contact/support page

---

## Security

| Feature | Status |
|---------|--------|
| SQL injection protection (prepared statements) | ✅ every query (`security.php`: `db_query`, `db_row`) |
| XSS protection | ✅ every output escaped (`e()` for HTML, `js()` for scripts) |
| CSRF protection | ✅ a token on every form that changes something |
| Password hashing | ✅ `password_hash()` / `password_verify()`; no plain-text password anywhere |
| Access control | ✅ admin pages only for an account with `is_admin = 1`, checked in the database on every request |
| Login rate limiting | ✅ 3 failed attempts lock the account for 1 hour (stored in the database) |
| Session | ✅ new session id at sign-in, HttpOnly and SameSite cookie (Secure over HTTPS) |
| Database credentials | ✅ never in the code: `config.local.php` (ignored by Git, from `config.example.php`) or environment variables |
| Demo data | ✅ 100% fictitious (`seed_demo.sql`: example.com addresses, passwords stored hashed); no real person's data in the repository or its history |
| HTTPS enforcement | ⚠️ Configure via server (Apache/Nginx) |

> **Note:** This project was built for educational purposes. Security fixes of 2026-12-01 (shared security scan): see `docs/agent/HANDOFF.md`. Before any real deployment: HTTPS, a real identity check for password resets, and a review of the money flows.

---

## Project Structure

```
bank.atlas.bk/
├── index.php           # Login page
├── register.php        # Registration form
├── server.php          # Registration handler (prepared statements)
├── login.php           # Login handler (prepared statements)
├── logout.php          # Session destroy
├── atlasmoney.php      # Main dashboard (balance + recent transactions)
├── SendMoney.php       # Money transfer
├── transactionDetail.php # Full transaction history
├── forgetPassword.php  # How to reset a password (through an agent)
├── ResetPassword.php   # Change of password by the signed-in user
├── updateProfile.php   # Profile
├── delete.php          # Account deletion
├── Withdraw.php        # Withdrawal through an agent
├── AdminPage.php       # Admin dashboard
├── AdminFees.php       # Fee management
├── Assistance.php      # Support page (form)
├── Assistance1.php     # Support request handler
├── security.php        # Shared start: session, CSRF, escaping, access checks, prepared queries
├── db_connect.php      # Database connection (config.local.php or environment variables)
├── config.example.php  # Template of config.local.php (the real file is ignored by Git)
├── schema.sql          # Database structure, no data
├── seed_demo.sql       # Fictitious demo data, local demo only
├── tests/              # End-to-end security test
├── atlas.css           # Main styles
└── .github/workflows/  # CI pipeline
```

---

## Database Schema

The full schema is `schema.sql`: tables `atlasin` (users, with `password` hashed, `is_admin`, `role` = `user` or `agent`,
`failed_logins`, `locked_until`), `transaction` and `assistance`. Amounts are `DECIMAL(15,2)`.

---

## Setup

### Requirements
- PHP 8.x
- MySQL 8.x
- Apache / Nginx (XAMPP / WAMP for local dev)

### Installation

```bash
# 1. Clone the repository
git clone https://github.com/ApollonASM8977/bank.atlas.bk.git

# 2. Create the database and import the structure (phpMyAdmin or the MySQL CLI)
mysql -u root -p -e "CREATE DATABASE atlasmoney CHARACTER SET utf8mb4"
mysql -u root -p atlasmoney < schema.sql
#    Local demo only (never on a real server): fictitious accounts
mysql -u root -p atlasmoney < seed_demo.sql

# 3. Configure the connection (only if it is not XAMPP's default root without password):
#    copy config.example.php to config.local.php and fill it in (ignored by Git),
#    or set the environment variables DB_HOST, DB_USER, DB_PASSWORD, DB_NAME

# 4. Place in your web server root (e.g. htdocs/ for XAMPP)
# 5. Open http://localhost/bank.atlas.bk/
```

### Create the administrator

`seed_demo.sql` holds fictitious accounts for a local demo: `0100000002`, `0100000003` and the agent `0100000004`,
all with the demo password `AtlasDemo-2026` (stored hashed). Never import it on a real server.

Account 1 is the administrator (it receives the fees) and has no usable password. Give it one of your own, once, on
your computer:

```bash
php -r "echo password_hash('choose-a-long-password', PASSWORD_DEFAULT), PHP_EOL;"
# then, in MySQL:  UPDATE atlasin SET password = '<the line printed above>' WHERE id = 1;
```

Agents (who receive withdrawals): `UPDATE atlasin SET role = 'agent' WHERE phone = '...';`

The database of an older version (password column `int(4)`, no `is_admin`) must be imported again from `schema.sql` (and `seed_demo.sql` for the demo).

### Security test

`tests/security_e2e.py` replays the security checks against a running copy (36 checks). It changes accounts: use a throwaway database only (see the header of the script).

---

## Tech Stack

| Layer | Technology |
|-------|-----------|
| Backend | PHP 8.x |
| Database | MySQL 8.x |
| Frontend | HTML5, CSS3, JavaScript |
| Server | Apache (XAMPP/WAMP) |

---

## Author

**Aboubacar Sidick Meite** — [@ApollonASM8977](https://github.com/ApollonASM8977)

---

© 2026 Aboubacar Sidick Meite (ApollonASM8977) — All Rights Reserved

