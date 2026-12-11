<?php
require_once __DIR__ . '/../common/bootstrap.php';
require_once __DIR__ . '/lib.php';
$pdo = db();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'pseudo') {                                   // choix du pseudonyme
        $p = trim($_POST['pseudo'] ?? '');
        if (!preg_match('/^[A-Za-z0-9_\-]{2,20}$/', $p)) {
            $error = 'Pseudonyme : 2 à 20 caractères (lettres, chiffres, _ ou -).';
        } else {
            $_SESSION['pseudo'] = $p;
            header('Location: index.php'); exit;
        }
    } elseif ($action === 'message' && isset($_SESSION['pseudo'])) { // envoi d'un message (POST)
        $m = trim($_POST['message'] ?? '');
        if ($m === '' || mb_strlen($m) > 500) {
            $error = 'Message vide ou trop long (500 caractères maximum).';
        } else {
            $pdo->prepare('INSERT INTO chat_messages (pseudo, message) VALUES (?, ?)')->execute([$_SESSION['pseudo'], $m]);
            header('Location: index.php'); exit;                   // PRG : évite le renvoi du formulaire
        }
    } elseif ($action === 'quit') {
        unset($_SESSION['pseudo']);
        header('Location: index.php'); exit;
    }
}

page_start('TP03 — CHAT');
?>
<h1>Salon de discussion</h1>
<?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>

<?php if (!isset($_SESSION['pseudo'])): ?>
  <form method="post" class="card">
    <input type="hidden" name="action" value="pseudo">
    <label>Choisissez un pseudonyme <input name="pseudo" maxlength="20" required autofocus></label>
    <button class="btn">Rejoindre le salon</button>
  </form>
<?php else: ?>
  <div class="card wide">
    <div class="toolbar">
      <span>Connecté en tant que <strong><?= e($_SESSION['pseudo']) ?></strong></span>
      <span>
        <label class="check"><input type="checkbox" id="auto" checked> Actualisation auto (3 s)</label>
        <button type="button" class="btn small" id="refresh">↻ Actualiser</button>
        <form method="post" class="inline"><input type="hidden" name="action" value="quit"><button class="btn small secondary">Changer de pseudo</button></form>
      </span>
    </div>
    <div id="messages" class="messages"><?php chat_render($pdo); ?></div>
    <form method="post" class="chat-form">
      <input type="hidden" name="action" value="message">
      <input type="text" name="message" maxlength="500" placeholder="Votre message..." autocomplete="off" required autofocus>
      <button class="btn">Envoyer</button>
    </form>
    <p class="hint">Les <?= CHAT_LIMIT ?> derniers messages sont affichés.</p>
  </div>
  <script>
    const box = document.getElementById('messages');
    box.scrollTop = box.scrollHeight;
    async function refresh() {
      const r = await fetch('messages.php');
      if (!r.ok) return;
      const stick = box.scrollTop + box.clientHeight >= box.scrollHeight - 40;
      box.innerHTML = await r.text();
      if (stick) box.scrollTop = box.scrollHeight;
    }
    document.getElementById('refresh').addEventListener('click', refresh);
    setInterval(() => { if (document.getElementById('auto').checked) refresh(); }, 3000);
  </script>
<?php endif; ?>
<?php page_end();
