<?php
// src/auth.php
session_start();

function isLoggedIn()
{
    return isset($_SESSION['user_id']);
}

function isAdmin()
{
    return isLoggedIn() && isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function requireLogin()
{
    if (!isLoggedIn()) {
        header('Location: index.php');
        exit;
    }
}

function requireAdmin()
{
    requireLogin();
    if (!isAdmin()) {
        header('Location: dashboard.php'); // Ou uma página de erro 403
        exit;
    }
}

function logout()
{
    session_destroy();
    header('Location: index.php');
    exit;
}
?>