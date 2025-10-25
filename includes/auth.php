<?php
session_start();

function isLoggedIn() {
    return isset($_SESSION['user']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: login.php");
        exit;
    }
}

function isAdmin() {
    return isLoggedIn() && $_SESSION['user']['tipUtilizator'] === 'Admin';
}

function isClient() {
    return isLoggedIn() && $_SESSION['user']['tipUtilizator'] === 'Client';
}
