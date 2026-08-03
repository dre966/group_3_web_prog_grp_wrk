<?php
    require_once(__DIR__ . "/config/constants.php");

    //if they're already logged in, send them straight to their dashboard instead of a landing page
    $user = currentUser();
    if($user){
        header("Location: ".BASE_URL."/views/".$user["role"]."/dashboard.php");
        exit;
    }

    $pageTitle = "Hostel Management System";
    include(INCLUDES_PATH."/header.php");
?>

<div class="landing-hero">
    <h1>Managing Hostel Life, Made Simple.</h1>
    <p>Book your room, track your fee status, and stay on top of everything in one place.</p>
    <div class="landing-actions">
        <a href="<?= BASE_URL.ROUTE_REGISTER ?>" class="btn btn-primary">Get Started</a>
        <a href="<?= BASE_URL.ROUTE_LOGIN ?>" class="btn">Login</a>
    </div>
</div>

<div class="dashboard-grid">
    <div class="card">
        <h2>Room Booking</h2>
        <p>Browse available rooms and book one in a couple of clicks - no forms, no queues.</p>
    </div>
    <div class="card">
        <h2>Fee Payments</h2>
        <p>Upload your payment receipt and track its status until it's confirmed.</p>
    </div>
    <div class="card">
        <h2>Admin Oversight</h2>
        <p>Admins manage students, rooms, and bookings from a single dashboard.</p>
    </div>
</div>

<?php
    include(INCLUDES_PATH. "/footer.php");
?>