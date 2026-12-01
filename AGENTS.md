# AGENTS.md — bank.atlas.bk

**Read first.** The owner's rules for every project (mandatory checklists, synchronisation at the start and end of every session, standing rules) are in `AGENTS-master.md`, in the owner's private repository `agents-rules`, cloned at `~/agents-rules` on each of the owner's computers and loaded automatically by the global `~/.claude/CLAUDE.md`. Apply them before anything else. If they are not in your context, read `~/agents-rules/AGENTS-master.md` first; if you cannot, ask the owner before working. This file only holds what is specific to this project.

## This project

- **What it is**: Atlas Money, a mobile money web application inspired by Wave and Orange Money (accounts, transfers, withdrawals, administration). The current version (decision of the owner, 2026-12-01); `AtlasMoney` is the archived first version.
- **Category**: Personnel; public repository: nothing private may be written in it (no secret, no private matter).
- **Stack**: PHP 8, MySQL, HTML/CSS/JS, GitHub Actions (`bank.yml` on `main`).
- **Install, run, test**:
  - Local PHP and MySQL (for example XAMPP); import `schema.sql`, then `seed_demo.sql` for a local demo; the connection reads `config.local.php` (ignored by Git, template `config.example.php`), else DB_HOST, DB_USER, DB_PASSWORD, DB_NAME, else XAMPP defaults (never commit credentials). Create the administrator as `README.md` says.
  - Security test: `tests/security_e2e.py` against a running copy on a throwaway database (36 checks must pass; how: header of the script).
- **Branches**: work and test on `stg`; `main` is production and only receives work the owner has validated, merged from `stg` on the owner's OK. A push to `main` deploys: the workflow `bank.yml` runs.
- **Security scan**: `.github/workflows/security.yml` calls the shared kit `ApollonASM8977/security-kit` (gitleaks on the whole history, OSV-Scanner, Semgrep; read-only, pinned by commit) on every push to `stg` and `main`, every pull request, by hand, and on Mondays once the file is on the default branch; it fails when a secret is found. `.github/dependabot.yml` opens monthly update pull requests to `stg` (active only from the default branch). Report: `docs/agent/SECURITY_REPORT.md`, regenerated with `python security_report.py --only bank.atlas.bk` from the security-kit folder.
- **Folder**: mini-PC `D:\My Project\Personnel\bank.atlas.bk`; on another computer, `~/agents-rules/sync-all.cmd` clones it in the same place under that computer's root.
- **Where we are**: `docs/agent/HANDOFF.md` (read first).
- **Rules learned on this project**:
  - Every page starts with `require_once __DIR__ . '/security.php';` and uses its helpers: `db_query`/`db_row` (prepared statements only), `e()` for HTML and `js()` for scripts, `csrf_field()` in every POST form and `csrf_check()` in its handler, `require_login()` / `require_admin($conn)`.
  - No real account, password or personal data in the code, the SQL files or the README (public repository): `seed_demo.sql` only holds fictitious example.com accounts with the documented demo password, stored hashed; any other `.sql` file is ignored by Git.
  - The history was rewritten on the owner's OK to remove the old dump with real people's data (`docs/agent/HANDOFF.md`): never commit a real dump again.
- **Council** (master section 3D): default experts Sécurité Red Team, Sécurité Blue Team, Finance / business, Juridique / conformité (payments).
