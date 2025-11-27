<?php
require_once __DIR__ . '/db.php';
session_start();

function isLogged() {
    return !empty($_SESSION['user']);
}

function requireAuth() {
    if (!isLogged()) {
        header('Location: login.php');
        exit;
    }
}

function loginUser($email, $password) {
    $pdo = getPDO();
    $stmt = $pdo->prepare("SELECT id, nome, email, senha FROM usuarios WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['senha'])) {
        // proteger: não guardar senha
        unset($user['senha']);
        $_SESSION['user'] = $user;
        return true;
    }
    return false;
}

function logoutUser() {
    $_SESSION = [];
    if (ini_get("session.use_cookies")) {
        setcookie(session_name(), '', time()-42000, '/');
    }
    session_destroy();
}
