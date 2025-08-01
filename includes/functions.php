<?php
require_once __DIR__ . '/../config/db.php';

// Sanitize user input
function clean($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

// Run a safe query
function query($sql, $params = []) {
    global $pdo;
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt;
}

// Redirect helper
function redirect($url) {
    header("Location: $url");
    exit;
}

// Flash message
function flash($name, $message = "", $class = "success") {
    if (!empty($message)) {
        $_SESSION[$name] = ["msg" => $message, "class" => $class];
    } elseif (!empty($_SESSION[$name])) {
        echo "<div class='alert alert-{$_SESSION[$name]['class']}'>{$_SESSION[$name]['msg']}</div>";
        unset($_SESSION[$name]);
    }
}
?>
