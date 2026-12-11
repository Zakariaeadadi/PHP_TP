<?php
const CHAT_LIMIT = 20;   // N derniers messages affichés

// Affiche les N derniers messages, du plus ancien au plus récent
function chat_render(PDO $pdo): void {
    $rows = $pdo->query('SELECT * FROM (SELECT * FROM chat_messages ORDER BY id DESC LIMIT ' . CHAT_LIMIT . ') t ORDER BY id ASC')->fetchAll();
    if (!$rows) { echo '<p class="empty">Aucun message pour le moment. Soyez le premier !</p>'; return; }
    $me = $_SESSION['pseudo'] ?? '';
    foreach ($rows as $m) {
        echo '<div class="msg' . ($m['pseudo'] === $me ? ' me' : '') . '">'
           . '<span class="meta">' . e($m['pseudo']) . ' • ' . e(date('d/m/Y H:i:s', strtotime($m['created_at']))) . '</span>'
           . '<div>' . nl2br(e($m['message'])) . '</div></div>';
    }
}
