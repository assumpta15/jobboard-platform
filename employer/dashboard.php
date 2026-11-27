<?php
session_start();
include "../config/db.php";

/* Protect page */
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'employer'){
header("Location: ../login.php");
exit();
}

$user_id = $_SESSION['user_id'];

/* Get jobs posted */
$sql = "SELECT * FROM jobs WHERE employer_id='$user_id'";
$result = mysqli_query($conn,$sql);

/* Count applications */
$sql1 = "SELECT COUNT(*) as total FROM applications
JOIN jobs ON applications.job_id = jobs.id
WHERE jobs.employer_id='$user_id'";

$res1 = mysqli_query($conn,$sql1);
$applications = mysqli_fetch_assoc($res1)['total'];

/* Count jobs */
$sql2 = "SELECT COUNT(*) as total FROM jobs WHERE employer_id='$user_id'";
$res2 = mysqli_query($conn,$sql2);
$count = mysqli_fetch_assoc($res2)['total'];

/* Get applications */
$app_sql = "SELECT applications.*, jobs.title, users.name, users.email
FROM applications
JOIN jobs ON applications.job_id = jobs.id
JOIN users ON applications.seeker_id = users.id
WHERE jobs.employer_id='$user_id'
ORDER BY applications.id DESC";

$app_result = mysqli_query($conn,$app_sql);
$pageTitle = 'Employer dashboard';
$basePath = '../';
require __DIR__ . '/../includes/header.php';
?>
<main id="main" class="subpage subpage-wide">
    <header class="page-top">
        <div>
            <h1>Employer dashboard</h1>
            <p>Manage job listings and review applications.</p>
        </div>
        <a href="../post-job.php" class="button button-primary">Post a job</a>
    </header>
    <?php if (isset($_GET['status'])): ?>
        <p class="notice" role="status">Application status updated.</p>
    <?php elseif (isset($_GET['posted'])): ?>
        <p class="notice" role="status">Your job is now posted.</p>
    <?php endif; ?>

    <dl class="metrics" aria-label="Hiring overview">
        <div class="metric"><dt>Posted jobs</dt><dd><?= (int) $count ?></dd></div>
        <div class="metric"><dt>Applications received</dt><dd><?= (int) $applications ?></dd></div>
    </dl>

    <section class="dashboard-section" aria-labelledby="posted-title">
        <h2 id="posted-title">Your posted jobs</h2>
        <?php while ($job = $result->fetch_assoc()): ?>
            <article class="dashboard-card">
                <div>
                    <h3><?= h($job['title']) ?></h3>
                    <ul class="tags" aria-label="Role details">
                        <li><?= h($job['location']) ?></li>
                        <?php if (!empty($job['salary'])): ?><li><?= h($job['salary']) ?></li><?php endif; ?>
                    </ul>
                    <p><?= h($job['description']) ?></p>
                </div>
                <a class="button button-outline" href="../job-details.php?id=<?= (int) $job['id'] ?>">View listing</a>
            </article>
        <?php endwhile; ?>
        <?php if (!$count): ?>
            <div class="empty-state">
                <h3>No jobs posted yet</h3>
                <p>Publish your first listing to start receiving applications.</p>
            </div>
        <?php endif; ?>
    </section>

    <section class="dashboard-section" aria-labelledby="applicants-title">
        <h2 id="applicants-title">Applications received</h2>
        <?php while ($app = $app_result->fetch_assoc()): ?>
            <article class="dashboard-card">
                <div>
                    <h3><?= h($app['name']) ?></h3>
                    <p><?= h($app['title']) ?> &middot; <?= h($app['email']) ?></p>
                    <div class="dashboard-actions">
                        <a class="button button-outline" href="../uploads/<?= rawurlencode($app['cv']) ?>" download>Download CV</a>
                        <a class="button button-primary" href="../update-status.php?id=<?= (int) $app['id'] ?>&amp;status=accepted">Accept</a>
                        <a class="button button-danger" href="../update-status.php?id=<?= (int) $app['id'] ?>&amp;status=rejected">Reject</a>
                    </div>
                </div>
                <span class="status status-<?= h($app['status']) ?>"><?= h(ucfirst($app['status'])) ?></span>
            </article>
        <?php endwhile; ?>
        <?php if (!$applications): ?>
            <div class="empty-state"><h3>No applications received yet</h3></div>
        <?php endif; ?>
    </section>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
