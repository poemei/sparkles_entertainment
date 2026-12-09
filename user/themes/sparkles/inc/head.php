<?php
/* [AI:GPT-6.2 | 2026-12-08] */
/** Sparkles presentation shell and site metadata. */
$SITE = $GLOBALS['SITE'] ?? ($SITE ?? []);
$og = is_array($og ?? null) ? $og : [];
$siteName = (string) ($SITE['name'] ?? 'Sparkles Entertainment');
$pageTitle = (string) ($og['title'] ?? $siteName);
$description = (string) ($og['desc'] ?? $SITE['description'] ?? '');
$canonicalUrl = (string) ($og['url'] ?? URLROOT);
$ogType = (string) ($og['type'] ?? 'website');
$ogImage = trim((string) ($og['image'] ?? ''));
$e = static fn ($value): string => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<!doctype html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0d0b14">
    <title><?= $e($pageTitle) ?></title>
    <meta name="description" content="<?= $e($description) ?>">
    <meta name="keywords" content="<?= $e($SITE['keywords'] ?? '') ?>">
    <meta name="author" content="<?= $e($SITE['author'] ?? $siteName) ?>">
    <meta name="copyright" content="<?= $e($SITE['copyright_name'] ?? $siteName) ?>">
    <meta name="application-name" content="<?= $e($siteName) ?>">
    <link rel="canonical" href="<?= $e($canonicalUrl) ?>">
    <meta property="og:title" content="<?= $e($pageTitle) ?>">
    <meta property="og:url" content="<?= $e($canonicalUrl) ?>">
    <meta property="og:description" content="<?= $e($description) ?>">
    <meta property="og:type" content="<?= $e($ogType) ?>">
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="<?= $e($pageTitle) ?>">
    <meta name="twitter:description" content="<?= $e($description) ?>">
    <?php if ($ogImage !== ''): ?>
        <meta property="og:image" content="<?= $e($ogImage) ?>">
        <meta name="twitter:image" content="<?= $e($ogImage) ?>">
    <?php endif; ?>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="<?= $e(theme::assetUrl('css/site.css')) ?>">
</head>
<body class="sparkles">
<a class="sparkles-skip" href="#sparkles-content">Skip to content</a>
<header class="sparkles-header">
    <div class="sparkles-shell">
        <?php require __DIR__ . '/nav.php'; ?>
    </div>
</header>
<main id="sparkles-content" class="sparkles-shell sparkles-main">
<?php /* [End AI:GPT-6.2] */ ?>
