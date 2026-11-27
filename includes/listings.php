<?php

require_once __DIR__ . '/jobboard-mode.php';
require_once __DIR__ . '/demo-data.php';

function openJobs(?mysqli $connection, string $search = '', string $location = '', ?int $limit = null): array
{
    if (jobboardDemo()) {
        $jobs = array_filter(demoJobs(), static function (array $job) use ($search, $location): bool {
            $text = implode(' ', [$job['title'], $job['description'], $job['company_name']]);
            return stripos($text, $search) !== false && stripos($job['location'], $location) !== false;
        });

        return array_slice($jobs, 0, $limit);
    }

    $sql = "SELECT jobs.*, users.company_name
            FROM jobs
            JOIN users ON jobs.employer_id = users.id
            WHERE CONCAT_WS(' ', jobs.title, jobs.description, users.company_name) LIKE CONCAT('%', ?, '%')
              AND COALESCE(jobs.location, '') LIKE CONCAT('%', ?, '%')
            ORDER BY jobs.created_at DESC";
    if ($limit !== null) $sql .= ' LIMIT ' . max(0, $limit);

    $statement = $connection->prepare($sql);
    $statement->bind_param('ss', $search, $location);
    $statement->execute();

    return $statement->get_result()->fetch_all(MYSQLI_ASSOC);
}

function openJob(?mysqli $connection, int $jobId): ?array
{
    if (jobboardDemo()) {
        return demoJobs()[$jobId] ?? null;
    }

    $statement = $connection->prepare(
        'SELECT jobs.*, users.company_name FROM jobs JOIN users ON jobs.employer_id = users.id WHERE jobs.id = ?'
    );
    $statement->bind_param('i', $jobId);
    $statement->execute();

    return $statement->get_result()->fetch_assoc();
}
