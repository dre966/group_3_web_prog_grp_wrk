<?php
define('BASE_URL', 'http://localhost/hostel-management-system/');
// a role based path list so in sidebar.php i can loop through and create the navlinks
$admin_paths =["Dashboard"=>"dashboard.php", "Manage Bookings" => "manage-bookings.php", "Manage Rooms" => "manage-rooms.php", "Manage Students" => "manage-students.php"];
$student_paths = ["Dashboard" => "dashboard.php", "My Room" => "my-room.php", "Pay Fee" => "pay-fee.php"];
$guest_paths = ["Login"=>"login.php", "Signup"=>"register.php"];
?>