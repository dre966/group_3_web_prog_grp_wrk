<?php
require_once(__DIR__ . "/../../config/constants.php");
$pageTitle = "Register | Hostel Management System";
$error = flashGet("error");
//redirect to dashboard if user tries to navigate to register page after gaining role
if(isset($_SESSION["user"])){
    $role = $_SESSION["user"]["role"];
    header("Location: ".BASE_URL."/views/$role/dashboard.php");
}
$error = flashGet("error");
include(INCLUDES_PATH ."/header.php");
?>
include(INCLUDES_PATH ."/header.php");
?>

<!-- Form Container -->
<div id="auth-screen">
    <div id="auth-card">
        <h1>Create Account</h1>
        <p>Create A Hostel App Account</p>
         <?php if ($error): ?>
            <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <form action="<?php echo CONTROLLERS_URL?>/AuthController.php" method="post">
            <fieldset>
                <legend>First Name</legend>
                <input type="text" name="first_name" id="uname" class="txt-input" required>
            </fieldset>
            <fieldset>
                <legend>Last Name</legend>
                <input type="text" name="last_name" id="uname" class="txt-input" required>
            </fieldset>
            <fieldset>
                <legend>Email</legend>
                <input type="email" name="email" id="password" class="txt-input" required>
            </fieldset>
             <fieldset>
                <legend>Password</legend>
                <input type="password" name="password" id="password" class="txt-input" required>
            </fieldset>
            <input value="register" name="action" hidden/>
            <input type="submit" class="btn btn-primary btn-block" value="Create Account" required>
        </form>
        <p id="auth-footer">Already have an account? <a href="<?php echo BASE_URL . ROUTE_LOGIN?>">Sign In</a></p>
    </div>
</div>

<?php
include(INCLUDES_PATH. "/footer.php");
?>