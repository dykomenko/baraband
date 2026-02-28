<?php
/**
 * HEAD — Meta tags, fonts, styles
 *
 * Variables available:
 * $page_title       — page <title> (default: 'БАРАБЭНД — Шоу Барабанов Нового Формата')
 * $page_description — meta description
 * $page_theme       — color theme: 'orange' | 'green' | 'yellow' (default: 'orange')
 * $base_path        — relative path to root (default: '')
 */

$page_title       = $page_title ?? 'БАРАБЭНД — Шоу Барабанов Нового Формата';
$page_description = $page_description ?? 'БАРАБЭНД — шоу барабанов нового формата в Беларуси. Живой звук, хореография, харизма. Одержимость, Хиппи, Амазонки. Корпоративы, фестивали, праздники.';
$page_theme       = $page_theme ?? 'orange';
$base_path        = $base_path ?? '';
?>
<!DOCTYPE html>
<html lang="ru" data-theme="<?= htmlspecialchars($page_theme) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= htmlspecialchars($page_description) ?>">
    <meta name="keywords" content="шоу барабанов, барабанное шоу, Барабэнд, барабаны Минск, барабаны Беларусь, drum show, корпоратив, фестиваль">
    <meta property="og:title" content="<?= htmlspecialchars($page_title) ?>">
    <meta property="og:description" content="Живой звук, яркая хореография, дикая энергия. 600+ выступлений. Корпоративы, фестивали, праздники.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://baraband.by">
    <title><?= htmlspecialchars($page_title) ?></title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Montserrat:wght@700;800;900&display=swap" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- AOS Animations -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css">

    <!-- GLightbox -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css">

    <!-- Swiper -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">

    <!-- Main Styles -->
    <link rel="stylesheet" href="<?= $base_path ?>css/style.css">
</head>
<body>
