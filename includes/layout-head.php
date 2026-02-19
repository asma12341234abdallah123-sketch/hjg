<?php
$title = $title ?? 'منصة تعليمية';
$isAdminArea = strpos($_SERVER['SCRIPT_NAME'] ?? '', '/admin/') !== false;
$assetPrefix = $isAdminArea ? '..' : '.';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl" x-data="appTheme()" :class="dark ? 'dark' : ''">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= htmlspecialchars($title) ?></title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          colors: {
            ramadan: {
              50: '#f8fafc',
              500: '#0f766e',
              700: '#115e59',
              gold: '#f59e0b'
            }
          }
        }
      }
    };
  </script>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@sweetalert2/theme-borderless/borderless.min.css" />
  <link rel="stylesheet" href="https://cdn.plyr.io/3.7.8/plyr.css" />
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.tailwindcss.min.css" />
  <link rel="stylesheet" href="<?= $assetPrefix ?>/assets/css/styles.css" />
</head>
<body class="bg-slate-100 text-slate-900 dark:bg-slate-950 dark:text-slate-100 transition-colors">
