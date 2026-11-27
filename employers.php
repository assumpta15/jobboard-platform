<?php
require_once __DIR__ . '/includes/jobboard-mode.php';
if (!jobboardDemo()) session_start();

$pageTitle = 'For employers';
$activePage = 'employers';
require __DIR__ . '/includes/header.php';

$isEmployer = $signedIn && $role === 'employer';
?>
<main id="main" class="landing-main">
    <section class="landing-top employer-top" aria-labelledby="employer-title">
        <div class="page-width landing-hero">
            <div class="landing-copy">
                <h1 id="employer-title">Build your <em>team.</em></h1>
                <p>Publish job openings, review applications, and manage hiring from one dashboard.</p>
                <div class="hero-actions">
                    <a class="button button-orange" href="<?= h($employerLink) ?>"><?= jobboardDemo() ? 'Try the employer demo' : ($isEmployer ? 'Post a job' : 'Create an employer account') ?></a>
                    <?php if ($isEmployer): ?>
                        <a class="button button-outline" href="employer/dashboard.php">Go to dashboard</a>
                    <?php elseif (!$signedIn && !jobboardDemo()): ?>
                        <a class="button button-outline" href="login.php">Sign in</a>
                    <?php endif; ?>
                </div>
            </div>

            <figure class="landing-photo">
                <img src="assets/hiring-team.jpg" alt="Coworkers discussing a hire around a studio table" width="1200" height="800" fetchpriority="high">
            </figure>
        </div>
    </section>

    <section class="page-width landing-section" aria-labelledby="workflow-title">
        <div class="landing-section-title"><h2 id="workflow-title">How hiring works</h2></div>
        <div class="featured-grid hiring-steps">
            <article>
                <h3>Publish an opening</h3>
                <p>Add the title, location, and responsibilities candidates will see in their search results.</p>
            </article>
            <article>
                <h3>Review applications</h3>
                <p>Review candidate details and download CVs for the roles you’ve posted.</p>
            </article>
            <article>
                <h3>Update the status</h3>
                <p>Accept or reject applications from your employer dashboard. Candidates can track their status.</p>
            </article>
        </div>
    </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
