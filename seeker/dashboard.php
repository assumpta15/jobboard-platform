<?php
session_start();
include "../config/db.php";

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'seeker'){
header("Location: ../login.php");
exit();
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT applications.*, jobs.title, jobs.location, jobs.salary
FROM applications
JOIN jobs ON applications.job_id = jobs.id
WHERE applications.seeker_id = '$user_id'
ORDER BY applications.id DESC";

$result = mysqli_query($conn,$sql);
$pageTitle = 'My applications';
$basePath = '../';
require __DIR__ . '/../includes/header.php';
?>
<main id="main" class="subpage subpage-wide">
    <header class="page-top">
        <div>
            <h1>My applications</h1>
            <p>Welcome, <?= h($_SESSION['name']) ?>. Track the roles you’ve applied for.</p>
        </div>
        <a class="button button-primary" href="../index.php">Browse jobs</a>
    </header>

    <?php if (isset($_GET['submitted'])): ?>
        <p class="notice" role="status">Application submitted.</p>
    <?php endif; ?>

    <?php while ($application = $result->fetch_assoc()): ?>
        <article class="dashboard-card">
            <div>
                <h2><?= h($application['title']) ?></h2>
                <ul class="tags" aria-label="Role details">
                    <li><?= h($application['location']) ?></li>
                    <?php if (!empty($application['salary'])): ?><li><?= h($application['salary']) ?></li><?php endif; ?>
                </ul>
            </div>
            <span class="status status-<?= h($application['status']) ?>"><?= h(ucfirst($application['status'])) ?></span>
        </article>
    <?php endwhile; ?>

    <?php if (!$result->num_rows): ?>
        <div class="empty-state">
            <h2>No applications yet</h2>
            <p>Submitted applications will appear here with their current status.</p>
        </div>
    <?php endif; ?>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
