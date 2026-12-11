<?php
// Fichier commun à tous les TP : session, connexion PDO, fonctions utiles
session_start();

const DB_HOST = 'localhost';
const DB_NAME = 'tp_php';
const DB_USER = 'tp';
const DB_PASS = 'tp123';

function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
        } catch (PDOException $ex) {
            die('Connexion MySQL impossible : ' . htmlspecialchars($ex->getMessage()) . ' (avez-vous importé database.sql ?)');
        }
    }
    return $pdo;
}

// Échappement des sorties (protection XSS)
function e(?string $s): string { return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }

// Messages flash
function flash(string $msg, string $type = 'success'): void { $_SESSION['flash'] = ['type' => $type, 'msg' => $msg]; }
function show_flash(): void {
    if (!empty($_SESSION['flash'])) {
        echo '<div class="alert ' . e($_SESSION['flash']['type']) . '">' . e($_SESSION['flash']['msg']) . '</div>';
        unset($_SESSION['flash']);
    }
}

// Jeton CSRF pour les formulaires POST sensibles (suppression...)
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_field(): string { return '<input type="hidden" name="csrf" value="' . csrf_token() . '">'; }
function csrf_check(): void {
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) { http_response_code(403); die('Jeton CSRF invalide.'); }
}

// Gabarit HTML
function page_start(string $title, string $root = '../'): void {
    echo '<!DOCTYPE html><html lang="fr"><head><meta charset="UTF-8">'
       . '<meta name="viewport" content="width=device-width, initial-scale=1">'
       . '<title>' . e($title) . '</title><link rel="stylesheet" href="' . $root . 'common/style.css"></head><body>'
       . '<nav><a class="brand" href="' . $root . 'index.php">TP PHP &amp; MySQL</a>'
       . '<span>' . e($title) . '</span></nav><main>';
    show_flash();
}
function page_end(): void { echo '</main></body></html>'; }
