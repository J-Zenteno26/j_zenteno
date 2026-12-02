<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
<meta name="description" content="<?= htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8') ?>">
<meta name="keywords" content="ingeniería de software, arquitectura de software, modelado de datos, SaaS, sistemas a medida, ecommerce, integraciones, Chile, ZentDigital">
<link rel="canonical" href="<?= htmlspecialchars($canonical, ENT_QUOTES, 'UTF-8') ?>">
<meta name="robots" content="index, follow">
<meta name="theme-color" content="#6B5B7B">
<meta property="og:type" content="website">
<meta property="og:title" content="<?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?>">
<meta property="og:description" content="<?= htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8') ?>">
<meta property="og:url" content="<?= htmlspecialchars($canonical, ENT_QUOTES, 'UTF-8') ?>">
<meta property="og:image" content="https://zentdigital.cl/assets/img/editorial/workspace-800.webp">
<link rel="icon" type="image/png" href="/assets/img/editorial/symbol-purple.png">
<link rel="apple-touch-icon" href="/assets/img/editorial/symbol-purple.png">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/assets/css/editorial/tokens.css?v=2">
<link rel="stylesheet" href="/assets/css/editorial/base.css?v=2">
<link rel="stylesheet" href="/assets/css/editorial/layout.css?v=2">
<link rel="stylesheet" href="/assets/css/editorial/components.css?v=7">
<?php if ($pageKind === 'home'): ?>
<link rel="stylesheet" href="/assets/css/editorial/home.css?v=6">
<link rel="stylesheet" href="/assets/css/editorial/motion.css?v=2">
<link rel="stylesheet" href="/assets/css/editorial/projects.css?v=4">
<?php else: ?>
<link rel="stylesheet" href="/assets/css/editorial/pages.css?v=1">
<?php endif; ?>
<?php if ($pageKind !== 'legal'): ?>
<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','GTM-5J3SB63C');</script>
<?php endif; ?>
<?php if ($pageKind === 'home'): ?>
<script defer src="/assets/js/animations/network.js?v=2"></script>
<script defer src="/assets/js/editorial-projects.js?v=3"></script>
<script defer src="/assets/js/animations/geometry.js?v=2"></script>
<?php endif; ?>
<script defer src="/assets/js/editorial.js?v=6"></script>
<?php foreach (($pageStructuredData ?? []) as $schema): ?>
<script type="application/ld+json"><?= json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?></script>
<?php endforeach; ?>
</head>
<body class="zd-editorial">
<?php if ($pageKind !== 'legal'): ?><noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-5J3SB63C" height="0" width="0" style="display:none;visibility:hidden" title="Google Tag Manager"></iframe></noscript><?php endif; ?>
<a class="skip-link" href="#main">Saltar al contenido</a>
