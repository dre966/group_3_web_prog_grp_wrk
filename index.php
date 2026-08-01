<?php
//TODO:fix page title failing to show after requiring constants.php and loading with BASE_URL
$pageTitle = "Hostel Management System"; 
require_once(__DIR__ . "/config/constants.php");
require_once BASE_URL . "/config/db.php";
include(BASE_URL ."/includes/header.php");
?>

<?php
include(BASE_URL. "/includes/footer.php");
?>
