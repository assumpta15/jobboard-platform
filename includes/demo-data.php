<?php

function demoJobs(): array
{
    $jobs = [
        1 => [
            'id' => 1,
            'title' => 'Product Designer',
            'company_name' => 'Fieldwork Studio',
            'location' => 'Remote',
            'salary' => '$95,000–$120,000',
            'description' => 'Design intuitive tools for independent teams, from early research to polished product experiences.',
            'created_at' => '2026-11-25',
        ],
        2 => [
            'id' => 2,
            'title' => 'Frontend Engineer',
            'company_name' => 'Northstar Labs',
            'location' => 'London, UK',
            'salary' => '$90,000–$115,000',
            'description' => 'Build accessible web interfaces alongside a small product and design team.',
            'created_at' => '2026-11-24',
        ],
        3 => [
            'id' => 3,
            'title' => 'Growth Marketing Lead',
            'company_name' => 'Commonform',
            'location' => 'New York, NY',
            'salary' => '$85,000–$105,000',
            'description' => 'Help a growing studio sharpen its messaging, launch campaigns, and build an audience.',
            'created_at' => '2026-11-23',
        ],
    ];

    if (($_COOKIE['jobboard_demo_posted'] ?? '') === '1') {
        $jobs = [4 => [
            'id' => 4,
            'title' => 'Operations Coordinator',
            'company_name' => 'Demo Studio',
            'location' => 'Remote',
            'salary' => '$60,000–$75,000',
            'description' => 'Help a small team coordinate projects, document processes, and schedule work.',
            'created_at' => gmdate('Y-m-d'),
        ]] + $jobs;
    }

    return $jobs;
}

function demoApplicationIds(): array
{
    return array_values(array_filter(
        array_keys(demoJobs()),
        static fn (int $jobId): bool => ($_COOKIE['jobboard_demo_application_' . $jobId] ?? '') === '1'
    ));
}

function setDemoCookie(string $name, string $value): void
{
    setcookie($name, $value, [
        'expires' => time() + 7 * 86400,
        'path' => '/',
        'secure' => getenv('VERCEL') === '1' || !empty($_SERVER['HTTPS']),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}
