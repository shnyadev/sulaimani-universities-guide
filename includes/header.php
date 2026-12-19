<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/language.php';
?>
<!DOCTYPE html>
<html lang="<?= $htmlLang ?>" dir="<?= $direction ?>">
<head>
    <meta name="google" content="notranslate">
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="description"
          content="Explore universities, colleges and majors in Sulaimani.">

    <meta name="theme-color" content="#082d55">

    <title><?= uiText('footer_title') ?></title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com"
          crossorigin>

    <!-- Main Stylesheet -->
    <link rel="stylesheet" href="assests/css/style.css">

    <!-- Lucide Icons -->
      <script src="https://unpkg.com/lucide@0.468.0/dist/umd/lucide.min.js" defer></script>
      <script src="assests/js/main.js" defer></script>
      
      <script>
      document.addEventListener('DOMContentLoaded', function () {
            if (window.lucide) {
                  lucide.createIcons();
            }
      });
      </script>
</head>

<body>