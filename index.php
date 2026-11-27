<?php
session_start();
require __DIR__ . '/config/db.php';

$search = trim((string) filter_input(INPUT_GET, 'search'));
$location = trim((string) filter_input(INPUT_GET, 'location'));
$filtered = $search !== '' || $location !== '';

$listing = $conn->prepare(
    "SELECT jobs.*, users.company_name
     FROM jobs
     JOIN users ON jobs.employer_id = users.id
     WHERE CONCAT_WS(' ', jobs.title, jobs.description, users.company_name) LIKE CONCAT('%', ?, '%')
       AND COALESCE(jobs.location, '') LIKE CONCAT('%', ?, '%')
     ORDER BY jobs.created_at DESC"
);
$listing->bind_param('ss', $search, $location);
$listing->execute();
$jobs = $listing->get_result();
$count = $jobs->num_rows;

if (($_SESSION['role'] ?? null) === 'seeker' && isset($_SESSION['user_id'])) {
    $seekerId = (int) $_SESSION['user_id'];
    $status = $conn->query(
        "SELECT COUNT(*) AS total, COUNT(CASE WHEN status = 'accepted' THEN 1 END) AS accepted
         FROM applications WHERE seeker_id = $seekerId"
    )->fetch_assoc();
}

$pageTitle = 'Find jobs';
require __DIR__ . '/includes/header.php';
?>

<main id="main">
    <header class="board-heading">
        <div class="page-width">
            <h1>Find your next job</h1>
            <p>Browse open roles and apply directly to employers.</p>
        </div>
    </header>

    <div class="page-width listings-layout">
        <section class="search-panel" aria-labelledby="search-title">
            <div class="filter-heading">
                <h2 id="search-title">Search jobs</h2>
                <?php if ($filtered): ?>
                    <a href="index.php">Clear filters</a>
                <?php endif; ?>
            </div>
            <form class="job-search" method="get">
                <div class="search-field">
                    <label for="search">Keyword</label>
                    <input id="search" name="search" type="search" value="<?= h($search) ?>" placeholder="Title, skill, or company">
                </div>
                <div class="search-field">
                    <label for="location">Location</label>
                    <input id="location" name="location" type="search" value="<?= h($location) ?>" placeholder="City or remote">
                </div>
                <button class="button button-primary" type="submit">Search jobs</button>
            </form>
        </section>

        <section class="job-results" aria-labelledby="results-title">
            <div class="section-top">
                <h2 id="results-title"><?= $filtered ? 'Search results' : 'Latest job listings' ?></h2>
                <p class="result-count"><?= $count ?> <?= $count === 1 ? 'role' : 'roles' ?> found</p>
            </div>

            <?php while ($job = $jobs->fetch_assoc()): ?>
                <?php $postedAt = strtotime($job['created_at'] ?? ''); ?>
                <article class="listing-card">
                    <div class="listing-copy">
                        <h3><a href="job-details.php?id=<?= (int) $job['id'] ?>"><?= h($job['title']) ?></a></h3>
                        <p class="listing-company"><?= h($job['company_name'] ?: 'Employer') ?></p>
                        <ul class="listing-meta" aria-label="Role details">
                            <li><?= h($job['location']) ?></li>
                            <?php if (!empty($job['salary'])): ?><li><?= h($job['salary']) ?></li><?php endif; ?>
                        </ul>
                        <p class="listing-description"><?= h($job['description']) ?></p>
                    </div>
                    <div class="listing-actions">
                        <?php if ($postedAt !== false): ?>
                            <time datetime="<?= date('Y-m-d', $postedAt) ?>">Posted <?= date('M j, Y', $postedAt) ?></time>
                        <?php endif; ?>
                        <a class="button button-outline" href="apply.php?job_id=<?= (int) $job['id'] ?>">Apply now</a>
                    </div>
                </article>
            <?php endwhile; ?>

            <?php if (!$count): ?>
                <div class="empty-state">
                    <h3><?= $filtered ? 'No matching roles' : 'No open roles yet' ?></h3>
                    <?php if ($filtered): ?>
                        <p>Try a different job title or location.</p>
                        <a class="button button-outline" href="index.php">Show all jobs</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </section>

        <aside class="listings-aside" aria-label="<?= isset($status) ? 'Application overview' : 'For employers' ?>">
            <div class="aside-card">
                <?php if (isset($status)): ?>
                    <h2>Your applications</h2>
                    <dl class="aside-stats">
                        <div><dt>Submitted</dt><dd><?= (int) $status['total'] ?></dd></div>
                        <div><dt>Accepted</dt><dd><?= (int) $status['accepted'] ?></dd></div>
                    </dl>
                    <a class="aside-link" href="seeker/dashboard.php">My applications</a>
                <?php else: ?>
                    <h2>For employers</h2>
                    <p>Post jobs and review applications from your dashboard.</p>
                    <a class="aside-link" href="<?= h($employerLink) ?>">Post a job</a>
                <?php endif; ?>
            </div>
        </aside>
    </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
