<?php
    require_once(__DIR__."/../../config/constants.php");
    $pageTitle = "Dashboard | Hostel Management App";
    requireLogin(); //check if the user has already logged in and allow access to the page based on that
    requireRole("admin"); //check if the user has access tp the page
    $admin = $_SESSION["user"];

    //total students on the platform
    $query = "SELECT COUNT(*) AS total FROM users WHERE role = 'student'";
    try{
        $stmt = $pdo->prepare($query);
        $stmt->execute();
        $totalStudents = $stmt->fetch()["total"];
    }catch(PDOException $e){
        $totalStudents = 0;
        error_log($e->getMessage());
    }

    //how many rooms exist in total, and how many of those are currently vacant
    $query = "SELECT COUNT(*) AS total FROM rooms";
    try{
        $stmt = $pdo->prepare($query);
        $stmt->execute();
        $totalRooms = $stmt->fetch()["total"];
    }catch(PDOException $e){
        $totalRooms = 0;
        error_log($e->getMessage());
    }

    $query = "
        SELECT COUNT(*) AS total FROM rooms r
        WHERE NOT EXISTS (
            SELECT 1 FROM bookings b
            WHERE b.r_id = r.r_id AND b.check_out_date IS NULL
        )
    ";
    try{
        $stmt = $pdo->prepare($query);
        $stmt->execute();
        $vacantRooms = $stmt->fetch()["total"];
    }catch(PDOException $e){
        $vacantRooms = 0;
        error_log($e->getMessage());
    }

    //active bookings right now (students currently checked in)
    $query = "SELECT COUNT(*) AS total FROM bookings WHERE check_out_date IS NULL";
    try{
        $stmt = $pdo->prepare($query);
        $stmt->execute();
        $activeBookings = $stmt->fetch()["total"];
    }catch(PDOException $e){
        $activeBookings = 0;
        error_log($e->getMessage());
    }

    //payments waiting on a decision - the number admins actually care about seeing first
    $query = "SELECT COUNT(*) AS total FROM payments WHERE status = 'pending'";
    try{
        $stmt = $pdo->prepare($query);
        $stmt->execute();
        $pendingPayments = $stmt->fetch()["total"];
    }catch(PDOException $e){
        $pendingPayments = 0;
        error_log($e->getMessage());
    }

    include(INCLUDES_PATH."/header.php");
?>
<div class="dashboard-welcome">
    <h1>Welcome Back <?= htmlspecialchars($admin["first_name"])." ".htmlspecialchars($admin["last_name"]) ?></h1>
    <p>Overview Of Hostel Occupancy And Pending Actions</p>

    <div class="dashboard-grid">
        <div class="card">
            <h2>Students</h2>
            <div class="info-row">
                <span class="label">Total Registered</span>
                <span class="value"><?= $totalStudents ?></span>
            </div>
            <div class="card-action">
                <a href="<?= BASE_URL ?>/views/admin/manage-students.php" class="btn">Manage Students</a>
            </div>
        </div>

        <div class="card">
            <h2>Rooms</h2>
            <div class="info-row">
                <span class="label">Total Rooms</span>
                <span class="value"><?= $totalRooms ?></span>
            </div>
            <div class="info-row">
                <span class="label">Currently Vacant</span>
                <span class="value"><?= $vacantRooms ?></span>
            </div>
            <div class="card-action">
                <a href="<?= BASE_URL ?>/views/admin/manage-rooms.php" class="btn">Manage Rooms</a>
            </div>
        </div>

        <div class="card">
            <h2>Bookings</h2>
            <div class="info-row">
                <span class="label">Active Bookings</span>
                <span class="value"><?= $activeBookings ?></span>
            </div>
            <div class="info-row">
                <span class="label">Pending Payments</span>
                <span class="value">
                    <?php if($pendingPayments > 0): ?>
                        <span class="status-badge status-pending"><?= $pendingPayments ?> Awaiting Review</span>
                    <?php else: ?>
                        <span class="status-badge status-paid">All Clear</span>
                    <?php endif; ?>
                </span>
            </div>
            <div class="card-action">
                <a href="<?= BASE_URL ?>/views/admin/manage-bookings.php" class="btn btn-primary">Manage Bookings</a>
            </div>
        </div>
    </div>
</div>

<?php
    include(INCLUDES_PATH."/footer.php");
?>