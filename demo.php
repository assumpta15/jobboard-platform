<?php

require_once __DIR__ . '/includes/jobboard-mode.php';
require_once __DIR__ . '/includes/demo-data.php';

if (!jobboardDemo()) {
    http_response_code(404);
    exit('Page not found');
}

$view = filter_input(INPUT_GET, 'view') ?: 'overview';
$jobId = filter_input(INPUT_GET, 'job_id', FILTER_VALIDATE_INT);
$jobs = demoJobs();
$job = $jobId ? ($jobs[$jobId] ?? null) : null;
$applications = demoApplicationIds();
$action = $_POST['action'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($view === 'apply' && $job && $action === 'apply') {
        setDemoCookie('jobboard_demo_application_' . $jobId, '1');
        header('Location: demo.php?view=seeker', true, 303);
        exit;
    }

    if ($view === 'employer' && $action === 'post') {
        setDemoCookie('jobboard_demo_posted', '1');
        header('Location: demo.php?view=employer', true, 303);
        exit;
    }
}

$pageTitle = 'Try JobBoard';
require __DIR__ . '/includes/header.php';
?>
<main id="main" class="subpage">
    <?php if ($view === 'apply' && $job): ?>
        <a class="back-link" href="job-details.php?id=<?= (int) $job['id'] ?>">Back to job details</a>
        <section class="panel form-panel">
            <h1>Try an application</h1>
            <p>Send a sample application for <?= h($job['title']) ?> at <?= h($job['company_name']) ?>.</p>
            <?php if (in_array($jobId, $applications, true)): ?>
                <p class="notice">This sample application is already in your dashboard.</p>
                <a class="button button-outline" href="demo.php?view=seeker">View sample applications</a>
            <?php else: ?>
                <form method="post">
                    <button class="button button-orange" name="action" value="apply">Submit sample application</button>
                </form>
            <?php endif; ?>
        </section>
    <?php elseif ($view === 'seeker'): ?>
        <header class="page-top">
            <div><h1>Sample applications</h1><p>Track the demo applications you’ve submitted.</p></div>
            <a class="button button-outline" href="jobs.php">Browse jobs</a>
        </header>
        <?php foreach ($applications as $id): ?>
            <article class="dashboard-card">
                <div><h2><?= h($jobs[$id]['title']) ?></h2><p><?= h($jobs[$id]['company_name']) ?></p></div>
                <span class="status status-pending">Pending</span>
            </article>
        <?php endforeach; ?>
        <?php if (!$applications): ?>
            <div class="empty-state">
                <h2>No sample applications yet</h2>
                <p>Choose a listing and select Apply now to try it.</p>
            </div>
        <?php endif; ?>
    <?php elseif ($view === 'employer'): ?>
        <section class="panel form-panel">
            <h1>Employer demo</h1>
            <?php if (isset($jobs[4])): ?>
                <p class="notice">Your sample role is visible in your job listings.</p>
                <div class="hero-actions">
                    <a class="button button-primary" href="job-details.php?id=4">View sample role</a>
                    <a class="button button-outline" href="jobs.php">Browse jobs</a>
                </div>
            <?php else: ?>
                <p>Publish an example Operations Coordinator role to see how it appears in the job board.</p>
                <form method="post">
                    <button class="button button-orange" name="action" value="post">Post sample role</button>
                </form>
            <?php endif; ?>
        </section>
    <?php else: ?>
        <section class="panel">
            <h1>Try JobBoard</h1>
            <p>Browse sample jobs, submit a practice application, or publish an example role.</p>
            <div class="hero-actions">
                <a class="button button-orange" href="jobs.php">Browse sample jobs</a>
                <a class="button button-outline" href="demo.php?view=seeker">View sample applications</a>
                <a class="button button-outline" href="demo.php?view=employer">Try the employer demo</a>
            </div>
        </section>
    <?php endif; ?>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
