<?php
require_once __DIR__ . '/includes/listings.php';
$conn = null;
if (!jobboardDemo()) {
    session_start();
    require __DIR__ . '/config/db.php';
}

$jobId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$job = $jobId ? openJob($conn, $jobId) : null;

if (!$job) http_response_code(404);
$pageTitle = $job['title'] ?? 'Job not found';
require __DIR__ . '/includes/header.php';
?>
<main id="main" class="subpage">
    <a class="back-link" href="jobs.php">Back to all jobs</a>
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
            <a class="button button-primary" href="<?= h(applicationLink((int) $job['id'])) ?>">Apply now</a>
        </article>
    <?php else: ?>
        <section class="panel">
            <h1>Job not found</h1>
            <p>This opening may have been removed. Browse the latest listings to find another role.</p>
        </section>
    <?php endif; ?>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
