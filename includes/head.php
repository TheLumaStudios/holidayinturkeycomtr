<!DOCTYPE html>
<html lang="<?= $lang ?>" dir="<?= t('meta.lang_dir') ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= t('meta.title') ?></title>
    <meta name="description" content="<?= t('meta.description') ?>">
    <meta name="keywords" content="<?= t('meta.keywords') ?>">
    <meta name="robots" content="index, follow">
    <meta name="author" content="<?= SITE_NAME ?>">

    <!-- Canonical -->
    <link rel="canonical" href="<?= SITE_URL ?>/?lang=<?= $lang ?>">

    <!-- Hreflang alternates -->
    <?php foreach (SUPPORTED_LANGS as $l): ?>
    <link rel="alternate" hreflang="<?= $l ?>" href="<?= SITE_URL ?>/?lang=<?= $l ?>">
    <?php endforeach; ?>
    <link rel="alternate" hreflang="x-default" href="<?= SITE_URL ?>/?lang=tr">

    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?= SITE_URL ?>/?lang=<?= $lang ?>">
    <meta property="og:title" content="<?= t('meta.og_title') ?>">
    <meta property="og:description" content="<?= t('meta.og_desc') ?>">
    <meta property="og:image" content="<?= SITE_URL ?>/assets/images/og/og-<?= $lang ?>.jpg">
    <meta property="og:locale" content="<?= $lang === 'tr' ? 'tr_TR' : 'en_US' ?>">
    <meta property="og:site_name" content="<?= SITE_NAME ?>">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= t('meta.og_title') ?>">
    <meta name="twitter:description" content="<?= t('meta.og_desc') ?>">
    <meta name="twitter:image" content="<?= SITE_URL ?>/assets/images/og/og-<?= $lang ?>.jpg">

    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="/assets/images/icons/favicon.svg">

    <!-- Google Fonts: Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Stylesheets -->
    <link rel="stylesheet" href="/assets/css/main.css?v=<?= ASSETS_VERSION ?>">
    <link rel="stylesheet" href="/assets/css/layout.css?v=<?= ASSETS_VERSION ?>">
    <link rel="stylesheet" href="/assets/css/components.css?v=<?= ASSETS_VERSION ?>">
    <link rel="stylesheet" href="/assets/css/nav.css?v=<?= ASSETS_VERSION ?>">
    <link rel="stylesheet" href="/assets/css/sections.css?v=<?= ASSETS_VERSION ?>">
    <link rel="stylesheet" href="/assets/css/responsive.css?v=<?= ASSETS_VERSION ?>">

    <!-- Structured Data -->
    <?php include __DIR__ . '/schema.php'; ?>
</head>
<body class="lang-<?= $lang ?>">
