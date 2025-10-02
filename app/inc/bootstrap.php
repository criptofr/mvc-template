<?php

declare(strict_types=1);

// Pretiffy data
function pretiffy($data): void
{
    echo '<pre>';
    print_r($data);
    echo '</pre>';
}

// Define a cookie
function defineCookie(string $name, mixed $value, int $expires = 3600 * 30): void
{
    setcookie(
        $name,
        $value,
        [
            'expires' => $expires,
            'path' => '/',
            'domain' => $_SERVER['HTTP_HOST'],
            'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
            'httponly' => true,   // Not accessible via JavaScript
            'samesite' => 'Strict' // Prevent CSRF
        ]
    );
}

// Detect language (cookie > URL > browser > default)
function getLanguage(): string
{
    $lang = $_GET['lang'] ?? $_COOKIE['lang'] ?? substr($_SERVER['HTTP_ACCEPT_LANGUAGE'], 0, 2);
    return in_array($lang, APP_LANGUAGES) ? $lang : 'fr';
}

// Normalize path
function normalizePath(string $path): string
{
    // Filtre les caractères non valides (évite injections)
    $path = filter_var($path, FILTER_SANITIZE_URL);

    // Slashes multiples → un seul
    $path = preg_replace('#/+#', '/', $path);

    // Supprimer slash final sauf /
    if ($path !== '/') {
        $path = rtrim($path, '/');
    }

    return $path;
}

// Set language
function setLanguage(): void
{
    // Initialize language
    $lang = 'en'; // Default
    if (isset($_GET['lang'])) {
        $lang = $_GET['lang'];
    } elseif (isset($_COOKIE['lang'])) {
        $lang = $_COOKIE['lang'];
    }

    // Validate
    if (!in_array($lang, APP_LANGUAGES)) {
        $lang = 'en';
    }

    // Set language cookie
    defineCookie('lang', $lang, time() + 3600 * 30);
}

// Get json message
function json_message(bool $success, string $message, string $page = ""): string
{
    header('Content-Type: application/json');
    return json_encode(['success' => $success, 'message' => $message, 'page' => $page]);
}
