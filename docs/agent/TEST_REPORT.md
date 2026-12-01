# TEST_REPORT — bank.atlas.bk

## 2026-12-01 — security fixes, end-to-end

Environment: MariaDB 11.4.14 portable (`mariadb-11.4.14-winx64.zip`, SHA-256 checked against downloads.mariadb.org), bound to
127.0.0.1, throwaway data folder deleted afterwards; PHP 8.4.28 built-in server with `-d extension=mysqli`; database settings
through DB_HOST / DB_USER / DB_PASSWORD / DB_NAME (the new `db_connect.php` path).

| Test | Result |
|---|---|
| `php -l` on every PHP file | OK |
| No raw query, no unescaped output, a CSRF check in every POST handler (static checks) | OK |
| `tests/security_e2e.py` against the fixed code (fresh import of `atlasmoney.sql`) | **36/36 PASS**, no PHP warning in the server log |
| 2026-12-01, after the history cleanup: fresh import of `schema.sql` + `seed_demo.sql` (3 tables, 4 fictitious accounts), demo accounts 2 and 4 sign in with the demo password, administrator 1 cannot | **PASS** |
| `tests/security_e2e.py` on that import | **36/36 PASS**, no PHP warning in the server log |
| The same test against the code before the fixes (`ac3839e~1`, same schema) | 27 FAIL (some are knock-on failures of the broken registration): proves the test detects the flaws |
| Shared scan (Semgrep) on `ac3839e` | 0 finding (5 before) |
| Browser: sign-in page and AdminPage after an admin sign-in | pages render as before; a profile name `<script>…</script>` is shown as text in the fee list |

What the end-to-end test covers: registration (CSRF, hashed password, short password refused), admin pages (403 for a user,
admin only), new session id at sign-in, sign-in lock counted in the database (new cookies do not lift it), same answer for an
unknown number and a wrong password, transfers (CSRF, decimal fee of 1%, no overdraft), withdrawals (agents only), stored XSS
(HTML and script contexts, admin list), blank profile fields kept, SQL injection through the new password, wrong old password,
no password reset from an email, assistance (signed-in, CSRF, text stored as typed), account deletion (CSRF), sign-out.

Not tested: Apache/XAMPP itself (only PHP's built-in server), HTTPS (Secure cookie), a real e-mail or SMS reset (does not exist).
How to run it again: see the header of `tests/security_e2e.py` (throwaway database only).
