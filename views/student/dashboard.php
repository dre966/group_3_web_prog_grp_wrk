<?php
    require_once(__DIR__."/../../config/constants.php");
    $pageTitle = "Dashboard | Hostel Management App";
    requireLogin(); //check if the user has already logged in and allow access to the page based on that
    requireRole("student"); //check if the user has access tp the page
    include(INCLUDES_PATH."/header.php");
    $student = $_SESSION["user"];
?>
    
<div class="dashboard-welcome">
    <h1>Welcome Back <?= htmlspecialchars($student['first_name'])." ". htmlspecialchars($student["last_name"])?></h1>
    <p>Overview Of Your Room Allocation & Fee Status</p>
    
    <div class="dashboard-grid" id="dashboard-container" data-uid="<?= htmlspecialchars($student["id"] ?? 0)?>">

        <!-- details Cards-->
        <div class="card room-card">
            <h2>Assigned Room Info</h2>
            <div id="room-loading">
                Loading room details...
            </div>
            <!-- success State (Hidden by default) -->
            <div id="room-data" style="display: none;">
                <div class="info-row">
                    <span class="label">Block:</span>
                    <span class="value" id="val-block"></span>
                </div>
                <div class="info-row">
                    <span class="label">Room Number:</span>
                    <span class="value" id="val-room"></span>
                </div>
                <div class="info-row">
                    <span class="label">Capacity:</span>
                    <span class="value" id="val-capacity"></span>
                </div>
            </div>

            <!-- no Room State (Hidden by default) -->
            <div id="no-room-notice" class="no-room-notice" style="display: none;">
                <p>You have not been assigned a room yet.</p>
                <a href="<?= BASE_URL ?>/views/student/my-room.php" class="btn">Request a Room</a>
            </div>
        </div>

        <!-- 2. fee Payment Status Card -->
        <div class="card payment-card">
            <h2>Fee Payment Status</h2>
            
            <div class="status-badge status-pending" id="val-status-badge">
                Pending
            </div>

            <div class="info-row" style="margin-top: 15px;">
                <span class="label">Room Rate (Amount Due):</span>
                <!-- value populates here -->
                <span class="value" id="val-rate">GHS 0.00</span> 
            </div>

            <div class="card-action">
                <a href="<?= BASE_URL ?>/views/student/payment.php" class="btn btn-primary">Upload Receipt / Pay</a>
            </div>
        </div>
        </div>

    </div>
</div>
<script src="<?= BASE_URL ?>/assets/js/ajax.js"></script>

<?php
    include(INCLUDES_PATH."/footer.php");
?>