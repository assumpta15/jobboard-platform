<?php

define('JOBBOARD_DEMO', true);
header('Cache-Control: private, no-store');

$pages = [
    'home' => 'index.php',
    'jobs' => 'jobs.php',
    'employers' => 'employers.php',
    'details' => 'job-details.php',
    'demo' => 'demo.php',
];
$page = $_GET['page'] ?? 'home';

if (!is_string($page) || !isset($pages[$page])) {
    http_response_code(404);
    exit('Page not found');
}

require __DIR__ . '/../' . $pages[$page];
