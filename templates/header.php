<?php
$pageTitle = $pageTitle ?? APP_NAME;
$pageDescription = $pageDescription ?? tr(
    'Forge helps teams collect structured feedback, share secure evaluation links, and export polished PDF reports.',
    'Forge aide les équipes à collecter des retours structurés, partager des liens d’évaluation sécurisés et exporter des rapports PDF soignés.'
);
$bodyClass = $bodyClass ?? '';
?>
<!DOCTYPE html>
<html lang="<?= e(app_locale()) ?>" data-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="color-scheme" content="dark light">
  <meta name="description" content="<?= e($pageDescription) ?>">
  <title><?= e($pageTitle === APP_NAME ? APP_NAME : $pageTitle . ' - ' . APP_NAME) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <script>
    (function() {
      var theme = localStorage.getItem('cy_theme');
      if (!theme) {
        theme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
      }
      document.documentElement.setAttribute('data-theme', theme);
    })();
  </script>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      darkMode: ['attribute', '[data-theme="dark"]'],
      theme: {
        extend: {
          fontFamily: {
            sans: ['Geist', 'ui-sans-serif', 'system-ui']
          }
        }
      }
    };
  </script>
  <link rel="stylesheet" href="<?= asset_url('css/app.css') ?>">
  <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='8' fill='%231d4ed8'/%3E%3Cpath d='M8 10h16M8 16h12M8 22h8' stroke='white' stroke-width='2.5' stroke-linecap='round'/%3E%3C/svg%3E">
  <link rel='stylesheet' href='<?= asset_url('css/overrides.css') ?>'>
</head>
<body class="<?= e($bodyClass) ?>">
