# TP PHP & MySQL — 6 ateliers

## Installation (XAMPP / WAMP / Laragon, PHP 8.0+)
1. Copier le dossier dans `htdocs` (ou `www`).
2. Démarrer Apache + MySQL, puis importer `database.sql` dans phpMyAdmin.
3. Adapter les identifiants MySQL dans `common/bootstrap.php` si besoin.
4. Activer `extension=gd` dans php.ini (CAPTCHA en mode image) et `extension=fileinfo` (UPLOAD).
5. Ouvrir http://localhost/tp/ (adapter au nom du dossier).
6. TP05 : lancer une fois `tp05_session/setup.php` (comptes admin / Admin@123 et sara / Sara@1234).

| TP | Dossier | Points clés |
|----|---------|-------------|
| 01 | tp01_crud | PDO, requêtes préparées, recherche, tri (liste blanche), confirmation de suppression |
| 02 | tp02_captcha | Code (image GD, sensible à la casse) ou calcul, stockage en $_SESSION, rafraîchissement, renouvellement après échec |
| 03 | tp03_chat | Pseudo en session, POST, horodatage, N derniers messages, actualisation auto/manuelle |
| 04 | tp04_formulaire | preg_match, filter_var/filter_input, erreurs par champ, valeurs conservées, récapitulatif échappé |
| 05 | tp05_session | password_hash/verify, redirection si non connecté, profil, session_unset + session_destroy |
| 06 | tp06_upload | $_FILES, extension + MIME réel + taille, nom unique, codes d'erreur, galerie, suppression |

Sécurité transversale : sorties échappées (htmlspecialchars), requêtes préparées, jeton CSRF sur les suppressions.
