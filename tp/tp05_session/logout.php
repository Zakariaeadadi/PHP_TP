<?php
require_once __DIR__ . '/auth.php';
session_unset();                                  // nettoie les variables
if (ini_get('session.use_cookies')) {            // supprime le cookie de session
    $p = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
}
session_destroy();                                // détruit la session
session_start();                                  // nouvelle session pour le message flash
flash('Vous avez été déconnecté.');
header('Location: login.php');
exit;
