<?php
require_once __DIR__ . '/auth.php';
header('Location: ' . (is_logged() ? 'profil.php' : 'login.php'));
exit;
