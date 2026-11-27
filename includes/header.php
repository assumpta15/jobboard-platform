<?php
$pageTitle = $pageTitle ?? 'Find jobs';
$basePath = $basePath ?? '';
$activePage = $activePage ?? '';
$role = $_SESSION['role'] ?? null;
$signedIn = isset($_SESSION['user_id']);
$employerLink = $signedIn && $role === 'employer' ? $basePath . 'post-job.php' : $basePath . 'register.php?role=employer';

function h($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f6f8fb">
    <title><?= h($pageTitle) ?> | JobBoard</title>
    <link rel="stylesheet" href="<?= h($basePath) ?>assets/style.css">
</head>
<body>
<a class="skip-link" href="#main">Skip to content</a>
<header class="site-header">
    <nav class="page-width site-nav" aria-label="Main navigation">
        <a class="brand" href="<?= h($basePath) ?>index.php">JobBoard</a>

        <div class="nav-links">
            <a href="<?= h($basePath) ?>index.php"<?= $activePage === 'home' ? ' aria-current="page"' : '' ?>>Home</a>
            <a href="<?= h($basePath) ?>jobs.php"<?= $activePage === 'jobs' ? ' aria-current="page"' : '' ?>>Find jobs</a>
            <a href="<?= h($basePath) ?>employers.php"<?= $activePage === 'employers' ? ' aria-current="page"' : '' ?>>For employers</a>
            <?php if ($role === 'employer'): ?>
                <a href="<?= h($basePath) ?>employer/dashboard.php">Employer dashboard</a>
            <?php elseif ($role === 'seeker'): ?>
                <a href="<?= h($basePath) ?>seeker/dashboard.php">My applications</a>
            <?php endif; ?>
        </div>

        <div class="nav-actions">
            <?php if ($signedIn): ?>
                <a class="button button-outline" href="<?= h($basePath) ?>logout.php">Sign out</a>
            <?php else: ?>
                <a href="<?= h($basePath) ?>login.php">Sign in</a>
                <a class="button button-outline" href="<?= h($basePath) ?>register.php">Create account</a>
            <?php endif; ?>
        </div>
    </nav>
</header>
