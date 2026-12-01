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
    l'ancien README et de l'ancien `login.php` remplacés. **Poussé le 01/12/2026** sur l'accord « Yes, with main fixed » (conseil D-001) : `main` = `stg` = `security-cleanup`
    (`03df4ec`), push --force avec bail sur les anciens commits ; vérifié ensuite sur un clone neuf de GitHub : gitleaks 0 (23 commits),
    l'ancienne base dans aucun commit ; scans Security de `main` et `stg` verts.
  - Reste sur GitHub après le push : la référence de la pull request n° 1 (seul le support GitHub peut la purger : ticket à ouvrir
    par le propriétaire avec les premiers commits changés `386531b` et `1f9ffab`), les clones et les caches déjà faits.
  - **Sur tout autre ordinateur** : supprimer le dossier du dépôt et le recloner (ne jamais fusionner ni pousser depuis un ancien clone :
    l'ancien historique reviendrait). Ancien dossier de ce PC et sauvegarde : `~/backup-repos/` (privé, contient les données).
  - Dependabot a ouvert la PR n° 2 vers `stg` (actions/checkout 3.7.0 → 7.0.1, scan vert) : à relire.
  - **Vérifié de bout en bout le 01/12/2026** (MariaDB 11.4.14 portable, empreinte officielle vérifiée, base jetable sur 127.0.0.1,
    supprimée ensuite) : `schema.sql` puis `seed_demo.sql` s'importent (3 tables, 4 comptes, aucune adresse réelle) ; les comptes
    de démo 2 et 4 se connectent avec le mot de passe de démo, l'administrateur 1 non ; `tests/security_e2e.py` 36/36 ; aucun
    avertissement PHP.
  - Dependabot n° 2 (actions/checkout 7.0.1, même commit que celui vérifié pour security-kit) fusionnée dans `stg`.
