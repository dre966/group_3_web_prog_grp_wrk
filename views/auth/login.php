<?php
$pageTitle = "Hostel Management System";
$error = '';
require_once(__DIR__ . "/../../config/constants.php");
require_once BASE_URL . "/config/db.php";
include(BASE_URL ."/includes/header.php");
?>

<!-- Form Container -->
<div id="auth-screen">
    <div id="auth-card">
        <h1>Sign in</h1>
        <p>Access your HostelApp Account</p>
         <?php if ($error): ?>
            <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <form action="<?php echo BASE_URL?>controllers/AuthController.php" method="post">
            <fieldset>
                <legend>Username</legend>
                <input type="text" name="user_name" id="uname" class="txt-input">
            </fieldset>
            <fieldset>
                <legend>Password</legend>
                <input type="password" name="password" id="password" class="txt-input">
            </fieldset>
            <fieldset>
                <input type="checkbox" name="remember" id="remember">
                <label for="remember">Remember Me</label>
            </fieldset>
            <input type="submit" class="btn btn-primary btn-block" value="Sign In">
        </form>
        <p id="auth-footer">Dont have an account?<a href="<?php echo BASE_URL?>views/auth/register.php"> Create One</a></p>
    </div>
</div>

<?php
include(BASE_URL. "/includes/footer.php");
?>