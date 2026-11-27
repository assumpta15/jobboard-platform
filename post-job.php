<?php
session_start();
include "config/db.php";

if(!isset($_SESSION['user_id'])){
header("Location: login.php");
exit();
}

if(isset($_POST['post_job'])){

$title = $_POST['title'];
$description = $_POST['description'];
$location = $_POST['location'];
$salary = $_POST['salary'];
$employer_id = $_SESSION['user_id'];

$sql = "INSERT INTO jobs (title,description,location,salary,employer_id)
VALUES ('$title','$description','$location','$salary','$employer_id')";


if(mysqli_query($conn,$sql)){

header("Location: employer/dashboard.php?posted=success");
exit();

}else{
$error = "Could not publish the job. Please try again.";
}
}


$pageTitle = 'Post a job';
require __DIR__ . '/includes/header.php';
?>
<main id="main" class="subpage">
    <a href="employer/dashboard.php" class="back-link">Back to employer dashboard</a>
    <section class="panel form-panel" aria-labelledby="post-title">
        <h1 id="post-title">Post a job</h1>
        <p>Add the role details candidates will see on JobBoard.</p>
        <?php if (!empty($error)): ?>
            <p class="notice notice-error" role="alert"><?= h($error) ?></p>
        <?php endif; ?>
        <form method="post">
            <div class="form-field">
                <label for="title">Job title</label>
                <input type="text" id="title" name="title" required>
            </div>
            <div class="form-field">
                <label for="description">Job description</label>
                <textarea id="description" name="description" required></textarea>
            </div>
            <div class="form-field">
                <label for="location">Location</label>
                <input type="text" id="location" name="location" required>
            </div>
            <div class="form-field">
                <label for="salary">Salary <small>(optional)</small></label>
                <input type="text" id="salary" name="salary" placeholder="e.g. $80,000–$95,000">
            </div>
            <button class="button button-primary" name="post_job">Publish job</button>
        </form>
    </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
