<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Supported languages
$allowedLanguages = ['en', 'ku'];

// Change the selected language
if (
    isset($_GET['lang']) &&
    is_string($_GET['lang']) &&
    in_array($_GET['lang'], $allowedLanguages, true)
) {
    $_SESSION['lang'] = $_GET['lang'];
}

// Default language
$currentLang = $_SESSION['lang'] ?? 'en';

if (!in_array($currentLang, $allowedLanguages, true)) {
    $currentLang = 'en';
}

// HTML language and direction
$htmlLang = $currentLang === 'ku' ? 'ckb' : 'en';
$direction = $currentLang === 'ku' ? 'rtl' : 'ltr';

// Load translations
$translations = require __DIR__ . '/lang/' . $currentLang . '.php';

// Translation function
function uiText(string $key): string
{
    global $translations;

    return htmlspecialchars(
        $translations[$key] ?? $key,
        ENT_QUOTES,
        'UTF-8'
    );
}
