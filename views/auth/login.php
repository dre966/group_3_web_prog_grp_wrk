<?php
require_once __DIR__ . "/../../config/constants.php";
$pageTitle = "Login | Hostel Management System";
//redirect to dashboard if user tries to navigate to login page after gaining role
if(isset($_SESSION["user"])){
    $role = $_SESSION["user"]["role"];
    header("Location: ".BASE_URL."/views/$role/dashboard.php");
}
$error = flashGet("error");
include(INCLUDES_PATH ."/header.php");
?>

<!-- Form Container -->
<div id="auth-screen">
    <div id="auth-card">
        <h1>Sign in</h1>
        <p>Access your HostelApp Account</p>
         <?php if ($error): ?>
            <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <form action="<?php echo CONTROLLERS_URL?>/AuthController.php" method="post">
            <fieldset>
                <legend>Email</legend>
                <input type="email" name="email" id="uname" class="txt-input">
            </fieldset>
            <fieldset>
                <legend>Password</legend>
                <input type="password" name="password" id="password" class="txt-input">
            </fieldset>
            <fieldset>
                <input type="checkbox" name="remember" id="remember">
                <label for="remember">Remember Me</label>
            </fieldset>
            <input value="login" name="action" hidden/>
            <input type="submit" class="btn btn-primary btn-block" value="Sign In">
        </form>
        <p id="auth-footer">Dont have an account? <a href="<?php echo BASE_URL . ROUTE_REGISTER?>">Create One</a></p>
    </div>
</div>

<?php
include(INCLUDES_PATH. "/footer.php");
?>