<?php
if (isset($_GET['search']) || isset($_GET['location'])) {
    require __DIR__ . '/jobs.php';
    return;
}

session_start();
require __DIR__ . '/config/db.php';

$latestJobs = $conn->query(
    'SELECT jobs.id, jobs.title, jobs.location, jobs.salary, users.company_name
     FROM jobs JOIN users ON jobs.employer_id = users.id
     ORDER BY jobs.created_at DESC LIMIT 3'
);
$pageTitle = 'Find your next role';
$activePage = 'home';
require __DIR__ . '/includes/header.php';
?>
<main id="main" class="landing-main">
    <section class="landing-top" aria-labelledby="landing-title">
        <div class="page-width landing-hero">
            <div class="landing-copy">
                <h1 id="landing-title">Find your next <em>role.</em></h1>
                <p>Search open roles by keyword or location and apply directly to employers.</p>
                <form class="landing-search" action="jobs.php" method="get" aria-label="Search for jobs">
                    <?php require __DIR__ . '/includes/search-fields.php'; ?>
                    <button class="button button-orange" type="submit">Find jobs</button>
                </form>
            </div>

            <figure class="landing-photo">
                <img src="assets/career-workspace.jpg" alt="A professional reviewing notes at a shared workspace" width="1200" height="800" fetchpriority="high">
            </figure>
        </div>
    </section>

    <section class="page-width landing-section" aria-labelledby="latest-title">
        <div class="landing-section-title">
            <h2 id="latest-title">Latest openings</h2>
            <a class="button button-outline" href="jobs.php">Browse all jobs</a>
        </div>
        <?php if ($latestJobs->num_rows): ?>
            <div class="featured-grid">
                <?php while ($job = $latestJobs->fetch_assoc()): ?>
                    <article class="featured-job">
                        <p class="featured-company"><?= h($job['company_name'] ?: 'Employer') ?></p>
                        <h3><a href="job-details.php?id=<?= (int) $job['id'] ?>"><?= h($job['title']) ?></a></h3>
                        <ul class="listing-meta" aria-label="Role details">
                            <li><?= h($job['location']) ?></li>
                            <?php if (!empty($job['salary'])): ?><li><?= h($job['salary']) ?></li><?php endif; ?>
                        </ul>
                    </article>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="empty-state"><h3>No open roles yet</h3></div>
        <?php endif; ?>
    </section>

    <section class="page-width hiring-section" aria-labelledby="hiring-title">
        <div class="hiring-callout">
            <img src="assets/hiring-team.jpg" alt="Coworkers in a design studio planning together" width="1200" height="800" loading="lazy" decoding="async">
            <div>
                <h2 id="hiring-title">Hiring for your team?</h2>
                <p>Post an opening and review CVs in your employer dashboard.</p>
                <a class="button button-orange" href="employers.php">Explore employer tools</a>
            </div>
        </div>
    </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
