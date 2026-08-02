<?php
//TODO:fix page title failing to show after requiring constants.php and loading with BASE_URL
$pageTitle = "Hostel Management System"; 
require_once(__DIR__ . "/config/constants.php");
include(INCLUDES_PATH ."/header.php");
?>

<?php
include(INCLUDES_PATH. "/footer.php");
?>
