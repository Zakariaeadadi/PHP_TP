<?php
require_once __DIR__ . '/common/bootstrap.php';
page_start('Accueil', '');
?>
<h1>Travaux Pratiques PHP &amp; MySQL</h1>
<p>Six ateliers indépendants. Chaque dossier est autonome et utilise la base <code>tp_php</code>.</p>
<div class="grid">
  <a class="tile" href="tp01_crud/"><h3>TP 01 — CRUD</h3><p>Ajout, liste avec recherche et tri, édition, suppression avec confirmation</p></a>
  <a class="tile" href="tp02_captcha/"><h3>TP 02 — CAPTCHA</h3><p>Code alphanumérique ou calcul, rafraîchissement, vérification stricte</p></a>
  <a class="tile" href="tp03_chat/"><h3>TP 03 — CHAT</h3><p>Pseudonyme, messages horodatés, N derniers, actualisation auto/manuelle</p></a>
  <a class="tile" href="tp04_formulaire/"><h3>TP 04 — FORMULAIRE</h3><p>Validation serveur, erreurs par champ, récapitulatif sécurisé</p></a>
  <a class="tile" href="tp05_session/"><h3>TP 05 — SESSION</h3><p>Connexion, espace membre protégé, déconnexion</p></a>
  <a class="tile" href="tp06_upload/"><h3>TP 06 — UPLOAD</h3><p>Contrôles MIME/taille, renommage unique, galerie, suppression</p></a>
</div>
<?php page_end();
