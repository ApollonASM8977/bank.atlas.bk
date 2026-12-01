# HANDOFF — bank.atlas.bk

Dernière mise à jour : 01/12/2026.

## Où on en est

- `stg` = la branche de production + `AGENTS.md` + le scan de sécurité commun (déploiement du kit du 01/12/2026, accord du
  propriétaire « Oui, déploie partout ») : `.github/workflows/security.yml` (kit `ApollonASM8977/security-kit`) et `.github/dependabot.yml` (actions `/` ; PR mensuelles vers `stg`).
  Rien ne se déploie depuis `stg`.
- Rapport de sécurité : `docs/agent/SECURITY_REPORT.md` (dépôt public : compteurs seulement).

## Suite

- Le passage du lundi, Dependabot et CodeQL ne travaillent que sur la branche par défaut : ils verront `stg` après une fusion
  vers la branche de production, à faire avec l'accord du propriétaire.
- **Corrections du 01/12/2026** (accord « Oui, bank seulement » : bank.atlas.bk est la version gardée, AtlasMoney est archivé) :
  - `forgetPassword.php` laissait n'importe qui changer le mot de passe de n'importe quel compte avec la seule adresse
    e-mail : la page renvoie maintenant vers un agent (vérification d'identité). Un vrai lien par e-mail ou SMS reste à faire.
  - `ResetPassword.php` : injection SQL (un utilisateur pouvait changer d'autres colonnes, son solde par exemple) ;
    l'ancien mot de passe est vérifié contre son empreinte, le nouveau est haché, 8 caractères au moins.
  - `AdminPage.php` / `AdminFees.php` : ouvertes à tout compte connecté ; maintenant `is_admin = 1` lu en base à chaque requête.
  - XSS stockée : un nom de profil s'affichait sans échappement dans l'historique des autres ; tout passe par `e()` / `js()`.
  - CSRF sur tous les formulaires (suppression de compte, profil, assistance, connexion, inscription) ; requêtes préparées partout.
  - Connexion : blocage compté en base par compte (vider ses cookies ne le contourne plus), nouvel identifiant de session.
  - Retrait : seulement vers un compte `role = 'agent'` ; montants comparés en décimaux (le solde pouvait passer sous 0).
  - Schéma : `password` en `int(4)` ne pouvait pas contenir un mot de passe haché (l'inscription ne marchait pas) ; colonnes
    `is_admin`, `role`, `failed_logins`, `locked_until` ; montants décimaux ; données d'exemple fictives sans mot de passe.
  - Supprimés : `registration.php` (inutilisé, lançait une inscription vide) et `atlas.js` (inutilisé, faille XSS signalée).
  - Vérifié : `php -l` sur tous les fichiers, aucune requête non préparée, aucun affichage non échappé, un jeton CSRF vérifié
    par chaque page qui reçoit un formulaire. **Vérifié de bout en bout le 01/12/2026** (accord « Oui, teste-la ») : `tests/security_e2e.py`, 36 contrôles sur 36 avec MariaDB 11.4.14 portable (empreinte officielle vérifiée, base jetable, supprimée ensuite) ; le même test contre l'ancien code : 27 échecs (preuve qu'il détecte les failles). Aucun avertissement PHP. Détail : `docs/agent/TEST_REPORT.md`.
- **Nettoyage du 01/12/2026** (branche `security-cleanup`, demande du propriétaire « vérifie tous les dépôts et nettoie-les ») :
  - `atlasmoney.sql` remplacé par `schema.sql` (structure seule, tables identiques à celles testées de bout en bout) et
    `seed_demo.sql` (comptes fictifs en example.com, mot de passe de démo stocké haché, administrateur sans mot de passe).
    `.gitignore` refuse tout autre `.sql`, `.env*` et `config.local.php`.
  - Identifiants de la base : `config.local.php` (ignoré, modèle `config.example.php`), sinon variables d'environnement.
    Vérifié : le fichier local passe avant l'environnement, le message d'erreur reste générique.
  - `delete.txt` supprimé (vieille copie de `delete.php` avec une requête non préparée).
  - Historique réécrit avec git filter-repo dans une copie à part (`~/cleanup-repos/bank.atlas.bk`), sauvegarde miroir
    `~/backup-repos/bank.atlas.bk-2026-12-01.git` : `atlasmoney.sql` retiré de tous les commits, identifiants de démo de
    l'ancien README et de l'ancien `login.php` remplacés. **Rien n'est poussé avant l'accord du propriétaire** (push --force).
  - Reste sur GitHub après le push : la référence de la pull request n° 1 (seul le support GitHub peut la purger), les clones
    et les caches déjà faits.
