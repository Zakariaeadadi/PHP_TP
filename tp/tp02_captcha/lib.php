<?php
// Génération et vérification du CAPTCHA (défi stocké dans $_SESSION)

// Mode "math" : génère une opération. Mode "code" : le code est généré par image.php
function captcha_new(string $mode): void {
    if ($mode === 'math') {
        $a = random_int(1, 12);
        $b = random_int(1, 12);
        $op = ['+', '-', '×'][random_int(0, 2)];
        if ($op === '-' && $a < $b) [$a, $b] = [$b, $a];       // pas de résultat négatif
        $res = $op === '+' ? $a + $b : ($op === '-' ? $a - $b : $a * $b);
        $_SESSION['cap_question'] = "$a $op $b = ?";
        $_SESSION['cap_answer'] = (string)$res;
    }
}

// Comparaison stricte (sensible à la casse pour le code, résultat exact pour le calcul)
// Le défi est consommé dans tous les cas : un nouveau sera généré.
function captcha_check(string $mode, string $input): bool {
    $input = trim($input);
    if ($mode === 'math') {
        $expected = $_SESSION['cap_answer'] ?? null;
        unset($_SESSION['cap_answer'], $_SESSION['cap_question']);
    } else {
        $expected = $_SESSION['cap_code'] ?? null;
        unset($_SESSION['cap_code']);
    }
    return $expected !== null && $input !== '' && hash_equals((string)$expected, $input);
}
