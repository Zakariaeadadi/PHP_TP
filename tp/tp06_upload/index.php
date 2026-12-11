<?php
require_once __DIR__ . '/../common/bootstrap.php';
$pdo = db();

const MAX_SIZE = 2 * 1024 * 1024; // 2 Mo
// Extensions autorisées => types MIME acceptés
const ALLOWED = [
    'jpg'  => ['image/jpeg'], 'jpeg' => ['image/jpeg'],
    'png'  => ['image/png'],  'gif'  => ['image/gif'],
    'pdf'  => ['application/pdf'],
    'txt'  => ['text/plain'],
];
$dir = __DIR__ . '/uploads/';

// Gestion explicite des codes d'erreur d'envoi
function upload_error_message(int $code): string {
    return match ($code) {
        UPLOAD_ERR_INI_SIZE   => 'Le fichier dépasse upload_max_filesize (php.ini).',
        UPLOAD_ERR_FORM_SIZE  => 'Le fichier dépasse la taille maximale du formulaire.',
        UPLOAD_ERR_PARTIAL    => "Le fichier n'a été que partiellement envoyé.",
        UPLOAD_ERR_NO_FILE    => "Aucun fichier n'a été sélectionné.",
        UPLOAD_ERR_NO_TMP_DIR => 'Dossier temporaire manquant sur le serveur.',
        UPLOAD_ERR_CANT_WRITE => "Échec d'écriture du fichier sur le disque.",
        UPLOAD_ERR_EXTENSION  => "Envoi bloqué par une extension PHP.",
        default               => "Erreur d'envoi inconnue (code $code).",
    };
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Si le total dépasse post_max_size, PHP vide $_POST et $_FILES (le jeton CSRF est alors absent)
    $tooBig = empty($_POST) && empty($_FILES) && (int)($_SERVER['CONTENT_LENGTH'] ?? 0) > 0;
    if (!$tooBig) csrf_check();

    if (!$tooBig && isset($_POST['delete_id'])) {                                   // SUPPRESSION
        $st = $pdo->prepare('SELECT nom_stocke FROM fichiers WHERE id = ?');
        $st->execute([(int)$_POST['delete_id']]);
        if ($f = $st->fetch()) {
            $path = $dir . basename($f['nom_stocke']);
            if (is_file($path)) unlink($path);
            $pdo->prepare('DELETE FROM fichiers WHERE id = ?')->execute([(int)$_POST['delete_id']]);
            flash('Fichier supprimé.');
        }
        header('Location: index.php'); exit;
    }

    // UPLOAD
    if ($tooBig) {
        $errors[] = 'La requête dépasse post_max_size (php.ini).';
    } else {
        $f = $_FILES['fichier'] ?? null;
        if (!$f || $f['error'] !== UPLOAD_ERR_OK) {
            $errors[] = upload_error_message($f['error'] ?? UPLOAD_ERR_NO_FILE);
        } else {
            $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
            $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);   // type réel, pas celui envoyé par le navigateur
            if (!isset(ALLOWED[$ext])) $errors[] = "Extension « $ext » non autorisée (" . implode(', ', array_keys(ALLOWED)) . ').';
            elseif (!in_array($mime, ALLOWED[$ext], true)) $errors[] = "Le contenu du fichier ($mime) ne correspond pas à son extension.";
            if ($f['size'] > MAX_SIZE) $errors[] = 'Fichier trop volumineux (2 Mo maximum).';

            if (!$errors) {
                $stored = bin2hex(random_bytes(12)) . '.' . $ext;               // nom unique : aucun écrasement possible
                if (move_uploaded_file($f['tmp_name'], $dir . $stored)) {
                    $pdo->prepare('INSERT INTO fichiers (nom_original, nom_stocke, mime, taille) VALUES (?,?,?,?)')
                        ->execute([mb_substr(basename($f['name']), 0, 255), $stored, $mime, $f['size']]);
                    flash('Fichier envoyé avec succès.');
                    header('Location: index.php'); exit;
                }
                $errors[] = "Impossible d'enregistrer le fichier sur le serveur.";
            }
        }
    }
}

$files = $pdo->query('SELECT * FROM fichiers ORDER BY id DESC')->fetchAll();
function human_size(int $b): string { return $b >= 1048576 ? round($b / 1048576, 1) . ' Mo' : max(1, round($b / 1024)) . ' Ko'; }

page_start('TP06 — UPLOAD');
?>
<h1>Gestionnaire de fichiers</h1>
<?php foreach ($errors as $er): ?><div class="alert error"><?= e($er) ?></div><?php endforeach; ?>

<form method="post" enctype="multipart/form-data" class="card">
  <?= csrf_field() ?>
  <input type="hidden" name="MAX_FILE_SIZE" value="<?= MAX_SIZE ?>">
  <label>Choisir un fichier
    <input type="file" name="fichier" required>
    <span class="hint">Autorisés : <?= e(implode(', ', array_keys(ALLOWED))) ?> — 2 Mo maximum</span>
  </label>
  <button class="btn">Envoyer</button>
</form>

<h2>Fichiers importés (<?= count($files) ?>)</h2>
<div class="gallery">
<?php foreach ($files as $f): $url = 'uploads/' . rawurlencode($f['nom_stocke']); ?>
  <div class="file">
    <?php if (str_starts_with($f['mime'], 'image/')): ?>
      <a href="<?= e($url) ?>" target="_blank"><img src="<?= e($url) ?>" alt="<?= e($f['nom_original']) ?>"></a>
    <?php else: ?>
      <div class="icon"><?= $f['mime'] === 'application/pdf' ? '📄' : '📝' ?></div>
    <?php endif; ?>
    <span class="name"><?= e($f['nom_original']) ?></span>
    <span class="hint"><?= e(human_size((int)$f['taille'])) ?> • <?= e(date('d/m/Y H:i', strtotime($f['created_at']))) ?></span>
    <div>
      <a class="btn small" href="<?= e($url) ?>" download="<?= e($f['nom_original']) ?>">Télécharger</a>
      <form method="post" class="inline" onsubmit="return confirm('Supprimer ce fichier ?')">
        <?= csrf_field() ?><input type="hidden" name="delete_id" value="<?= (int)$f['id'] ?>">
        <button class="btn small danger">Supprimer</button>
      </form>
    </div>
  </div>
<?php endforeach; ?>
<?php if (!$files): ?><p class="empty">Aucun fichier importé.</p><?php endif; ?>
</div>
<?php page_end();
