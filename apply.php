<?php

session_start();
include "config/db.php";

if(!isset($_SESSION['user_id'])){
header("Location: login.php");
exit();
}

if(!isset($_GET['job_id'])){
echo "Invalid job.";
exit();
}

$job_id = $_GET['job_id'];
$seeker_id = $_SESSION['user_id'];

if(isset($_POST['apply'])){

$cover_letter = $_POST['cover_letter'];
$linkedin = $_POST['linkedin'];

$cv = $_FILES['cv']['name'];
$tmp = $_FILES['cv']['tmp_name'];

# create unique file name
$cv_name = time() . "_" . $cv;

$upload_dir = __DIR__ . "/uploads/";
$folder = $upload_dir . $cv_name;

# prevent duplicate applications
$check = "SELECT * FROM applications 
WHERE job_id='$job_id' AND seeker_id='$seeker_id'";

$res = mysqli_query($conn,$check);

if(mysqli_num_rows($res) > 0){

$feedback = "You’ve already applied for this role.";

}else{

move_uploaded_file($tmp, $folder);

$sql = "INSERT INTO applications 
(job_id,seeker_id,cv,cover_letter,linkedin,status)
VALUES 
('$job_id','$seeker_id','$cv_name','$cover_letter','$linkedin','pending')";

if(mysqli_query($conn,$sql)){

header("Location: seeker/dashboard.php?submitted=1");
exit();

}else{

$feedback = "Could not submit your application. Please try again.";

}

}

}

$pageTitle = 'Apply for a job';
require __DIR__ . '/includes/header.php';
?>
<main id="main" class="subpage">
    <a href="job-details.php?id=<?= (int) $job_id ?>" class="back-link">Back to job details</a>
    <section class="panel form-panel" aria-labelledby="apply-title">
        <h1 id="apply-title">Apply for this role</h1>
        <p>Share your CV and any other details you’d like the hiring team to see.</p>
        <?php if (!empty($feedback)): ?>
            <p class="notice notice-error" role="alert"><?= h($feedback) ?></p>
        <?php endif; ?>
        <form method="post" enctype="multipart/form-data">
            <div class="form-field">
                <label for="cv">CV or résumé</label>
                <input type="file" id="cv" name="cv" required>
            </div>
            <div class="form-field">
                <label for="cover-letter">Cover letter <small>(optional)</small></label>
                <textarea id="cover-letter" name="cover_letter"></textarea>
            </div>
            <div class="form-field">
                <label for="linkedin">LinkedIn profile <small>(optional)</small></label>
                <input type="text" id="linkedin" name="linkedin" placeholder="https://linkedin.com/in/username">
            </div>
            <button class="button button-primary" name="apply">Submit application</button>
        </form>
    </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
