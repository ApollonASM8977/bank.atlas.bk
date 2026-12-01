# DECISIONS — bank.atlas.bk

### D-001 — 2026-12-01 — Réécrire l'historique public pour retirer les vraies données personnelles
- Conseil : complet, experts Sécurité Red Team, Sécurité Blue Team, Juridique / conformité ; audit À RENFORCER puis corrigé (confiance recalculée).
- Décision : retirer `atlasmoney.sql` (vrais noms, e-mails, téléphones, codes en clair) et `delete.txt` de tous les commits (git filter-repo 2.47.0 `--sensitive-data-removal`), remplacer les identifiants de l'admin de démo, puis push --force avec bail ; `main` reçoit la version corrigée (`security-cleanup`). Accord du propriétaire : « Yes, with main fixed ».
- Raisons : des données personnelles ne se « révoquent » pas, seule leur sortie de l'historique public réduit l'exposition ; sauvegarde miroir complète, dépôt inchangé depuis la sauvegarde, aucun fork, rien ne se déploie ; contenu réécrit prouvé propre (gitleaks 0) et identique par ailleurs.
- Options rejetées : écraser tout l'historique en un seul commit (perd l'historique des correctifs) ; rendre le dépôt privé (le propriétaire veut le montrer).
- Confiance : 90 % (Haute) = 9 faits vérifiés / 10, aucun plafond.
- Désaccord restant : le Contradicteur aurait préféré attendre la révocation des clés de TaxiApp-Users (sans objet ici : pas de clé dans ce dépôt).
- À revoir le : 2026-12-08 (ticket au support GitHub pour la PR n° 1).   Résultat constaté : push accepté, clone neuf propre (gitleaks 0).
