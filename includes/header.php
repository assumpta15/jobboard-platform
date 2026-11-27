<?php
require_once __DIR__ . '/jobboard-mode.php';

$pageTitle = $pageTitle ?? 'Find jobs';
$basePath = $basePath ?? '';
$activePage = $activePage ?? '';
$role = $_SESSION['role'] ?? null;
$signedIn = isset($_SESSION['user_id']);
$employerLink = $basePath . ($signedIn && $role === 'employer' ? 'post-job.php' : 'register.php?role=employer');
if (jobboardDemo()) $employerLink = $basePath . 'demo.php?view=employer';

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
            <?php if (jobboardDemo()): ?>
                <a class="button button-outline" href="<?= h($basePath) ?>demo.php">Try the demo</a>
            <?php elseif ($signedIn): ?>
                <a class="button button-outline" href="<?= h($basePath) ?>logout.php">Sign out</a>
            <?php else: ?>
                <a href="<?= h($basePath) ?>login.php">Sign in</a>
                <a class="button button-outline" href="<?= h($basePath) ?>register.php">Create account</a>
            <?php endif; ?>
        </div>
    </nav>
</header>
<?php if (jobboardDemo()): ?>
    <div class="demo-notice"><p class="page-width">Portfolio demo with sample jobs. Changes are saved in this browser.</p></div>
<?php endif; ?>
