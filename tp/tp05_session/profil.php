<?php
require_once __DIR__ . '/auth.php';
require_login();

$st = db()->prepare('SELECT username, email, created_at FROM membres WHERE id = ?');
$st->execute([$_SESSION['membre_id']]);
$m = $st->fetch();
if (!$m) { header('Location: logout.php'); exit; }

page_start('TP05 — Espace membre');
?>
<h1>Bienvenue, <?= e($m['username']) ?> 👋</h1>
<div class="card">
  <h2>Votre profil</h2>
  <dl>
    <dt>Identifiant</dt><dd><?= e($m['username']) ?></dd>
    <dt>Email</dt><dd><?= e($m['email']) ?></dd>
    <dt>Membre depuis</dt><dd><?= e(date('d/m/Y', strtotime($m['created_at']))) ?></dd>
    <dt>Connecté à</dt><dd><?= e(date('H:i:s', $_SESSION['login_time'])) ?></dd>
    <dt>ID de session</dt><dd><code><?= e(substr(session_id(), 0, 10)) ?>…</code></dd>
  </dl>
  <p><a class="btn danger" href="logout.php">Se déconnecter</a></p>
</div>
<?php page_end();
