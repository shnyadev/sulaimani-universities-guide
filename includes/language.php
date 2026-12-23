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

// Translate fixed degree levels stored in the database
function translateDegree(?string $degree): string
{
    global $currentLang;

    $raw = trim((string)$degree);
    if ($raw === '') {
        return '—';
    }

    if ($currentLang === 'ku') {
        $map = [
            'diploma'  => 'دبلۆم',
            'bachelor' => 'بەکالۆریۆس',
            'master'   => 'ماستەر',
            'phd'      => 'دکتۆرا',
        ];
        $key = strtolower($raw);
        if (isset($map[$key])) {
            return htmlspecialchars($map[$key], ENT_QUOTES, 'UTF-8');
        }
    }

    return htmlspecialchars($raw, ENT_QUOTES, 'UTF-8');
}

// Translate common study languages stored in the database
function translateStudyLanguage(?string $studyLanguage): string
{
    global $currentLang;

    $raw = trim((string)$studyLanguage);
    if ($raw === '') {
        return '—';
    }

    if ($currentLang === 'ku') {
        $translated = str_ireplace(
            ['English', 'Kurdish', 'Arabic', 'Turkish', 'Persian', ' & ', ' and '],
            ['ئینگلیزی', 'کوردی', 'عەرەبی', 'تورکی', 'فارسی', ' و ', ' و '],
            $raw
        );
        return htmlspecialchars($translated, ENT_QUOTES, 'UTF-8');
    }

    return htmlspecialchars($raw, ENT_QUOTES, 'UTF-8');
}
