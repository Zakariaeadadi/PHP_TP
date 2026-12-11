<?php
require_once __DIR__ . '/../common/bootstrap.php';

function is_logged(): bool { return isset($_SESSION['membre_id']); }

// Redirection automatique des visiteurs non connectés
function require_login(): void {
    if (!is_logged()) {
        flash('Veuillez vous connecter pour accéder à votre espace membre.', 'error');
        header('Location: login.php');
        exit;
    }
}
