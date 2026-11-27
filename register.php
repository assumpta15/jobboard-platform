<?php
session_start();
include "config/db.php";

$error = "";

if(isset($_POST['register'])){

$name = $_POST['name'];
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);
$role = $_POST['role'];
$company = $_POST['company_name'];

$sql = "INSERT INTO users (name,email,password,role,company_name)
VALUES ('$name','$email','$password','$role','$company')";

if(mysqli_query($conn,$sql)){

header("Location: login.php?registered=1");
exit();

}else{
$error = "Something went wrong. Please try again.";
}

}
$pageTitle = 'Create an account';
$selectedRole = ($_POST['role'] ?? $_GET['role'] ?? null) === 'employer' ? 'employer' : 'seeker';
require __DIR__ . '/includes/header.php';
?>
<main id="main" class="subpage">
    <section class="panel form-panel" aria-labelledby="register-title">
        <h1 id="register-title">Create an account</h1>
        <p>Apply for roles or post openings for your team.</p>
        <?php if ($error !== ''): ?>
            <p class="notice notice-error" role="alert"><?= h($error) ?></p>
        <?php endif; ?>
        <form method="post">
            <div class="form-field">
                <label for="role">I’m here to</label>
                <select name="role" id="role">
                    <option value="seeker"<?= $selectedRole === 'seeker' ? ' selected' : '' ?>>Find a job</option>
                    <option value="employer"<?= $selectedRole === 'employer' ? ' selected' : '' ?>>Hire for my team</option>
                </select>
            </div>
            <div class="form-field">
                <label for="name">Full name</label>
                <input type="text" id="name" name="name" autocomplete="name" required>
            </div>
            <div class="form-field">
                <label for="email">Email address</label>
                <input type="email" id="email" name="email" autocomplete="email" required>
            </div>
            <div class="form-field">
                <label for="company">Company name <small>(optional for job seekers)</small></label>
                <input type="text" id="company" name="company_name" autocomplete="organization">
            </div>
            <div class="form-field">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" autocomplete="new-password" required>
            </div>
            <button class="button button-primary" name="register">Create account</button>
        </form>
        <p class="auth-link">Already registered? <a href="login.php">Sign in</a></p>
    </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
