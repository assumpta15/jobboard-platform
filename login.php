<?php
session_start();
include "config/db.php";

$error = "";

if(isset($_POST['login'])){

$email = mysqli_real_escape_string($conn,$_POST['email']);
$password = $_POST['password'];

if(empty($email) || empty($password)){
$error = "Please fill all fields.";
}else{

$sql = "SELECT * FROM users WHERE email='$email' LIMIT 1";
$result = mysqli_query($conn,$sql);

if(mysqli_num_rows($result) == 1){

$user = mysqli_fetch_assoc($result);

if(password_verify($password,$user['password'])){

$_SESSION['user_id'] = $user['id'];
$_SESSION['name'] = $user['name'];
$_SESSION['role'] = $user['role'];

if($user['role'] == "employer"){
header("Location: employer/dashboard.php");
}else{
header("Location: seeker/dashboard.php");
}

exit();

}else{
$error = "Incorrect password.";
}

}else{
$error = "Account not found.";
}

}

}
$pageTitle = 'Sign in';
require __DIR__ . '/includes/header.php';
?>
<main id="main" class="subpage">
    <section class="panel form-panel" aria-labelledby="login-title">
        <h1 id="login-title">Sign in</h1>
        <p>Access your applications or employer dashboard.</p>
        <?php if (isset($_GET['registered'])): ?>
            <p class="notice" role="status">Account created. You can now sign in.</p>
        <?php endif; ?>
        <?php if ($error): ?>
            <p class="notice notice-error" role="alert"><?= h($error) ?></p>
        <?php endif; ?>
        <form method="post">
            <div class="form-field">
                <label for="email">Email address</label>
                <input type="email" id="email" name="email" autocomplete="email" required>
            </div>
            <div class="form-field">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" autocomplete="current-password" required>
            </div>
            <button class="button button-primary" name="login">Sign in</button>
        </form>
        <p class="auth-link">New to JobBoard? <a href="register.php">Create an account</a></p>
    </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
