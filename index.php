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

<main id="main" class="page-width jobs-page">
    <section class="search-hero" aria-labelledby="hero-title">
        <div class="hero-art" aria-hidden="true"><span></span></div>
        <div class="hero-copy">
            <p class="eyebrow">Job search</p>
            <h1 id="hero-title">Find work<br>that fits.</h1>
            <p>Explore open roles, meet your next team, and apply in one place.</p>
        </div>

        <form class="job-search" method="get">
            <div class="search-field">
                <label for="search">What</label>
                <input id="search" name="search" type="search" value="<?= h($search) ?>" placeholder="Job title, skill, or company">
            </div>
            <div class="search-field">
                <label for="location">Where</label>
                <input id="location" name="location" type="search" value="<?= h($location) ?>" placeholder="City or remote">
            </div>
            <button class="button button-lime" type="submit">Search jobs</button>
        </form>
    </section>

    <div class="listings-layout">
        <section class="job-results" aria-labelledby="results-title">
            <div class="section-top">
                <div>
                    <h2 id="results-title"><?= $filtered ? 'Search results' : 'Latest openings' ?></h2>
                    <p><?= $count ?> <?= $count === 1 ? 'role' : 'roles' ?> found</p>
                </div>
                <?php if ($filtered): ?>
                    <a href="index.php">Clear filters</a>
                <?php endif; ?>
            </div>

            <?php while ($job = $jobs->fetch_assoc()): ?>
                <?php
                $company = $job['company_name'] ?: 'Employer';
                preg_match('/^./us', $company, $initial);
                ?>
                <article class="listing-card">
                    <span class="company-mark" aria-hidden="true"><?= h($initial[0] ?? '?') ?></span>
                    <div class="listing-copy">
                        <p class="company-name"><?= h($company) ?></p>
                        <h3><a href="job-details.php?id=<?= (int) $job['id'] ?>"><?= h($job['title']) ?></a></h3>
                        <ul class="tags" aria-label="Role details">
                            <li><?= h($job['location']) ?></li>
                            <?php if (!empty($job['salary'])): ?><li><?= h($job['salary']) ?></li><?php endif; ?>
                        </ul>
                        <p class="listing-description"><?= h($job['description']) ?></p>
                    </div>
                    <a class="button button-outline listing-action" href="apply.php?job_id=<?= (int) $job['id'] ?>">Apply now</a>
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
            <?php if (isset($status)): ?>
                <div class="aside-card">
                    <h2>Your applications</h2>
                    <dl class="aside-stats">
                        <div><dt>Submitted</dt><dd><?= (int) $status['total'] ?></dd></div>
                        <div><dt>Accepted</dt><dd><?= (int) $status['accepted'] ?></dd></div>
                    </dl>
                    <a class="button button-primary" href="seeker/dashboard.php">My applications</a>
                </div>
            <?php else: ?>
                <div class="aside-card">
                    <span class="aside-mark" aria-hidden="true"></span>
                    <h2>Hiring for your team?</h2>
                    <p>Publish an opening and review applications in your employer dashboard.</p>
                    <a class="button button-primary" href="<?= h($employerLink) ?>">Post a job</a>
                </div>
            <?php endif; ?>
        </aside>
    </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
