<?php
session_start();
require __DIR__ . '/config/db.php';

$jobId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$job = null;
if ($jobId) {
    $statement = $conn->prepare(
        'SELECT jobs.*, users.company_name FROM jobs JOIN users ON jobs.employer_id = users.id WHERE jobs.id = ?'
    );
    $statement->bind_param('i', $jobId);
    $statement->execute();
    $job = $statement->get_result()->fetch_assoc();
}

if (!$job) http_response_code(404);
$pageTitle = $job['title'] ?? 'Job not found';
require __DIR__ . '/includes/header.php';
?>
<main id="main" class="subpage">
    <a class="back-link" href="index.php">Back to all jobs</a>
    <?php if ($job): ?>
        <article class="panel">
            <p class="company-name"><?= h($job['company_name']) ?></p>
            <h1><?= h($job['title']) ?></h1>
            <ul class="tags" aria-label="Role details">
                <li><?= h($job['location']) ?></li>
                <?php if (!empty($job['salary'])): ?><li><?= h($job['salary']) ?></li><?php endif; ?>
            </ul>
            <section class="details-copy" aria-labelledby="description-title">
                <h2 id="description-title">About the role</h2>
                <p><?= h($job['description']) ?></p>
            </section>
            <a class="button button-primary" href="apply.php?job_id=<?= (int) $job['id'] ?>">Apply now</a>
        </article>
    <?php else: ?>
        <section class="panel">
            <h1>Job not found</h1>
            <p>This opening may have been removed. Browse the latest listings to find another role.</p>
        </section>
    <?php endif; ?>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
