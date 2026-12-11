<?php
// À exécuter une fois : crée deux comptes de démonstration avec mots de passe hachés
require_once __DIR__ . '/../common/bootstrap.php';
$pdo = db();
$demo = [
    ['admin', 'admin@exemple.ma', 'Admin@123'],
    ['sara',  'sara@exemple.ma',  'Sara@1234'],
];
page_start('TP05 — Installation');
echo '<h1>Installation des comptes de démonstration</h1>';
foreach ($demo as [$u, $m, $p]) {
    $st = $pdo->prepare('SELECT COUNT(*) FROM membres WHERE username = ?');
    $st->execute([$u]);
    if ($st->fetchColumn() == 0) {
        $pdo->prepare('INSERT INTO membres (username, email, password) VALUES (?,?,?)')->execute([$u, $m, password_hash($p, PASSWORD_DEFAULT)]);
        echo '<div class="alert success">Compte créé : <strong>' . e($u) . '</strong> / ' . e($p) . '</div>';
    } else {
        echo '<div class="alert error">Le compte ' . e($u) . ' existe déjà.</div>';
    }
}
echo '<p><a class="btn" href="login.php">Aller à la connexion</a></p><p class="hint">Supprimez ce fichier après utilisation.</p>';
page_end();
