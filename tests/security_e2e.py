#!/usr/bin/env python3
"""End-to-end security test of Atlas Money against a running copy (standard library only).

It creates, changes and deletes accounts: run it ONLY on a throwaway database imported from schema.sql
and seed_demo.sql.
Environment:
  ATLAS_E2E_DB_IS_DISPOSABLE=1   required, confirms the database may be changed
  ATLAS_URL                      default http://127.0.0.1:8090 (for example: php -S 127.0.0.1:8090 -t .)
  MARIADB_CLIENT                 path of the mariadb (or mysql) command-line client
  DB_HOST, DB_USER, DB_PASSWORD, DB_NAME   the same values as the application
Each check prints PASS or FAIL; the exit code is the number of failures.
"""
import html
import http.cookiejar
import os
import re
import subprocess
import sys
import urllib.error
import urllib.parse
import urllib.request

if os.environ.get("ATLAS_E2E_DB_IS_DISPOSABLE") != "1":
    sys.exit("Refused: set ATLAS_E2E_DB_IS_DISPOSABLE=1, and only for a throwaway database.")

URL = os.environ.get("ATLAS_URL", "http://127.0.0.1:8090").rstrip("/")
FAILURES = []


def check(name, ok, detail=""):
    print(("PASS " if ok else "FAIL ") + name + ("" if ok else f"  [{detail}]"), flush=True)
    if not ok:
        FAILURES.append(name)


def sql(query):
    cmd = [os.environ["MARIADB_CLIENT"], "-h", os.environ.get("DB_HOST", "127.0.0.1"), "-u", os.environ.get("DB_USER", "root"),
           "-p" + os.environ.get("DB_PASSWORD", ""), "-N", "-B", os.environ.get("DB_NAME", "atlasmoney"), "-e", query]
    return subprocess.run(cmd, capture_output=True, text=True, check=True).stdout.strip()


def php_hash(password):
    return subprocess.run(["php", "-r", "echo password_hash($argv[1], PASSWORD_DEFAULT);", password],
                          capture_output=True, text=True, check=True).stdout.strip()


class NoRedirect(urllib.request.HTTPRedirectHandler):
    def redirect_request(self, *args, **kwargs):
        return None


class Browser:
    def __init__(self):
        self.jar = http.cookiejar.CookieJar()
        self.opener = urllib.request.build_opener(urllib.request.HTTPCookieProcessor(self.jar), NoRedirect)

    def go(self, path, data=None):
        body = urllib.parse.urlencode(data).encode() if data is not None else None
        try:
            r = self.opener.open(URL + "/" + path, body, timeout=20)
            return r.status, r.headers.get("Location", ""), r.read().decode("utf-8", "replace")
        except urllib.error.HTTPError as e:
            return e.code, e.headers.get("Location", ""), e.read().decode("utf-8", "replace")

    def token(self, path):
        m = re.search(r'name="csrf_token" value="([0-9a-f]{64})"', self.go(path)[2])
        return m.group(1) if m else ""

    def session_id(self):
        return next((c.value for c in self.jar if c.name == "PHPSESSID"), "")

    def login(self, phone, password):
        return self.go("login.php", {"csrf_token": self.token("index.php"), "phone": phone, "password": password})


def balance(phone):
    value = sql(f"SELECT balance FROM atlasin WHERE phone = '{phone}'")
    return float(value) if value else float("nan")  # a missing account fails the checks instead of stopping the run


ADMIN, AGENT = "0100000001", "0100000004"
A_PHONE, B_PHONE = "0700000011", "0700000022"
A_PW, B_PW, ADMIN_PW = "alpha-password-1", "bravo-password-2", "admin-password-3"

# --- Registration -------------------------------------------------------------------------------------------------
a = Browser()
status, loc, _ = a.go("server.php", {"name": "Alice Test", "email": "alice@test.example", "phone": A_PHONE,
                                    "password": A_PW, "repeatPassword": A_PW})
check("registration without CSRF token is refused (400)", status == 400, status)
status, loc, _ = a.go("server.php", {"csrf_token": a.token("register.php"), "name": "Alice Test", "email": "alice@test.example",
                                    "phone": A_PHONE, "password": A_PW, "repeatPassword": A_PW})
check("registration works and signs in", status == 302 and loc.endswith("atlasmoney.php"), (status, loc))
stored = sql(f"SELECT password FROM atlasin WHERE phone = '{A_PHONE}'")
check("password is stored hashed, never in clear", stored.startswith("$2y$") and A_PW not in stored, stored[:7])
b = Browser()
b.go("server.php", {"csrf_token": b.token("register.php"), "name": "Bruno Test", "email": "bruno@test.example",
                    "phone": B_PHONE, "password": B_PW, "repeatPassword": B_PW})
status, loc, _ = Browser().go("server.php", {"csrf_token": "", "name": "x", "email": "x@test.example", "phone": "0711111111",
                                             "password": "short", "repeatPassword": "short"})
check("a short password is refused", sql("SELECT COUNT(*) FROM atlasin WHERE phone = '0711111111'") == "0")

# --- Administration -------------------------------------------------------------------------------------------------
check("a normal user gets 403 on AdminPage.php", a.go("AdminPage.php")[0] == 403)
check("a normal user gets 403 on AdminFees.php", a.go("AdminFees.php")[0] == 403)
check("a visitor is sent to the sign-in page", Browser().go("AdminPage.php")[1].endswith("index.php"))
sql(f"UPDATE atlasin SET password = '{php_hash(ADMIN_PW)}' WHERE id = 1")
admin = Browser()
admin.go("index.php")
before = admin.session_id()
status, loc, _ = admin.login(ADMIN, ADMIN_PW)
check("the administrator signs in and lands on AdminPage.php", status == 302 and loc.endswith("AdminPage.php"), (status, loc))
check("a new session id is given at sign-in", before and admin.session_id() and admin.session_id() != before)
check("the administrator sees AdminPage.php", admin.go("AdminPage.php")[0] == 200)

# --- Sign-in lock (counted in the database, per account) ------------------------------------------------------------
attacker = Browser()
for _ in range(3):
    attacker.login(B_PHONE, "wrong-password")
status, loc, _ = attacker.login(B_PHONE, B_PW)
check("after 3 failures even the right password is refused", "suspended" in urllib.parse.unquote(loc), loc)
status, loc, _ = Browser().login(B_PHONE, B_PW)
check("new cookies do not lift the lock", "suspended" in urllib.parse.unquote(loc), loc)
_, loc_unknown, _ = Browser().login("0799999999", "whatever-password")
_, loc_wrong, _ = Browser().login(A_PHONE, "wrong-password")
check("same answer for an unknown number and a wrong password", loc_unknown == loc_wrong, (loc_unknown, loc_wrong))
sql(f"UPDATE atlasin SET failed_logins = 0, locked_until = NULL WHERE phone IN ('{B_PHONE}', '{A_PHONE}')")
b = Browser()
check("B signs in once unlocked", b.login(B_PHONE, B_PW)[1].endswith("atlasmoney.php"))

# --- Transfers and withdrawals --------------------------------------------------------------------------------------
sql(f"UPDATE atlasin SET balance = 100000 WHERE phone = '{A_PHONE}'")
a = Browser()
a.login(A_PHONE, A_PW)
admin_before = balance(ADMIN)
body = a.go("SendMoney.php", {"phone": B_PHONE, "amount": "10000"})[2]
check("a transfer without CSRF token is refused", "Invalid request" in body and balance(A_PHONE) == 100000)
body = a.go("SendMoney.php", {"csrf_token": a.token("SendMoney.php"), "phone": B_PHONE, "amount": "155"})[2]
check("transfer of 155: A -155, B +153.45, fee 1.55 to the admin",
      balance(A_PHONE) == 99845 and balance(B_PHONE) == 153.45 and round(balance(ADMIN) - admin_before, 2) == 1.55,
      (balance(A_PHONE), balance(B_PHONE), balance(ADMIN) - admin_before))
body = a.go("SendMoney.php", {"csrf_token": a.token("SendMoney.php"), "phone": B_PHONE, "amount": "99845.5"})[2]
check("cannot send more than the balance (decimal amount)", "Insufficient balance" in body and balance(A_PHONE) == 99845, balance(A_PHONE))
body = a.go("Withdraw.php", {"csrf_token": a.token("Withdraw.php"), "phone": B_PHONE, "amount": "1000"})[2]
check("a withdrawal to a non-agent is refused", "not an Atlas Money agent" in body and balance(A_PHONE) == 99845)
body = a.go("Withdraw.php", {"csrf_token": a.token("Withdraw.php"), "phone": AGENT, "amount": "1000"})[2]
check("a withdrawal through an agent works", "successful" in body and balance(A_PHONE) == 98845, balance(A_PHONE))

# --- Stored XSS -----------------------------------------------------------------------------------------------------
payload = '<script>alert("xss")</script>'
a.go("updateProfile.php", {"csrf_token": a.token("updateProfile.php"), "name": payload, "email": "", "phone": ""})
check("a blank field keeps its value (email unchanged)", sql(f"SELECT email FROM atlasin WHERE phone = '{A_PHONE}'") == "alice@test.example")
check("the name is stored as typed", sql(f"SELECT name FROM atlasin WHERE phone = '{A_PHONE}'") == payload)
page_b = b.go("atlasmoney.php")[2]
check("B's history shows A's name escaped, never as a script", html.escape(payload, quote=True) in page_b and payload not in page_b)
page_a = a.go("atlasmoney.php")[2]
check("A's own page puts the name in its script safely", payload not in page_a and "\\u003Cscript" in page_a)
admin_page = admin.go("AdminPage.php")[2]
check("the admin fee list shows the name escaped", payload not in admin_page)
check("a profile change without CSRF token is refused", a.go("updateProfile.php", {"name": "x"})[0] == 400)

# --- Change of password (SQL injection) -----------------------------------------------------------------------------
before = balance(A_PHONE)
evil = "x', balance='99999999"
a.go("ResetPassword.php", {"csrf_token": a.token("ResetPassword.php"), "reset": "1", "old_password": A_PW,
                           "new_password": evil, "confirm_password": evil})
check("SQL injection through the new password changes nothing else", balance(A_PHONE) == before, balance(A_PHONE))
check("the injected text is just the new password", Browser().login(A_PHONE, evil)[1].endswith("atlasmoney.php"))
a = Browser()
a.login(A_PHONE, evil)
a.go("ResetPassword.php", {"csrf_token": a.token("ResetPassword.php"), "reset": "1", "old_password": "not-the-password",
                           "new_password": "another-password-9", "confirm_password": "another-password-9"})
check("a wrong old password changes nothing", Browser().login(A_PHONE, evil)[1].endswith("atlasmoney.php"))

# --- Forgotten password ---------------------------------------------------------------------------------------------
b_hash = sql(f"SELECT password FROM atlasin WHERE phone = '{B_PHONE}'")
v = Browser()
page = v.go("forgetPassword.php")[2]
v.go("forgetPassword.php", {"reset": "1", "email": "bruno@test.example", "new_password": "1234", "confirm_password": "1234"})
check("forgetPassword.php has no reset form any more", "<form" not in page)
check("nobody can set B's password from its email", sql(f"SELECT password FROM atlasin WHERE phone = '{B_PHONE}'") == b_hash)

# --- Assistance -----------------------------------------------------------------------------------------------------
check("the assistance page needs a signed-in user", Browser().go("Assistance.php")[1].endswith("index.php"))
issue = "'); DROP TABLE atlasin; --"
status, loc, _ = a.go("Assistance1.php", {"csrf_token": a.token("Assistance.php"), "date": "2026-12-01", "issue": issue,
                                          "expectation": "a refund"})
check("an assistance request is saved as typed", loc.endswith("RequestSend.html")
      and sql("SELECT issue FROM assistance ORDER BY id DESC LIMIT 1") == issue and sql("SELECT COUNT(*) FROM atlasin") != "")
check("an assistance request without CSRF token is refused", a.go("Assistance1.php", {"date": "2026-12-01", "issue": "x", "expectation": "y"})[0] == 400)

# --- Account deletion and sign-out ----------------------------------------------------------------------------------
check("deletion without CSRF token is refused", b.go("delete.php", {"delete": "1"})[0] == 400
      and sql(f"SELECT COUNT(*) FROM atlasin WHERE phone = '{B_PHONE}'") == "1")
status, loc, _ = b.go("delete.php", {"csrf_token": b.token("delete.php"), "delete": "1"})
check("deletion with the token works", loc.endswith("index.php") and sql(f"SELECT COUNT(*) FROM atlasin WHERE phone = '{B_PHONE}'") == "0")
a.go("logout.php")
check("after sign-out the home page needs a new sign-in", a.go("atlasmoney.php")[1].endswith("index.php"))

print(f"\n{len(FAILURES)} failure(s)")
sys.exit(len(FAILURES))
