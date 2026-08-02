<?php
    require_once(__DIR__."/../../config/constants.php");
    $pageTitle = "Dashboard | Hostel Management App";
    requireLogin(); //check if the user has already logged in and allow access to the page based on that
    requireRole("admin"); //check if the user has access tp the page
    include(INCLUDES_PATH."/header.php");
    print_r($_SESSION);
?>
<?php
    include(INCLUDES_PATH."/footer.php");
?>