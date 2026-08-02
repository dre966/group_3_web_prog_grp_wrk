<?php
    require_once(__DIR__."/../../config/constants.php");
    $pageTitle = "My Room | Hostel Management App";
    requireLogin(); //check if the user has already logged in and allow access to the page based on that
    requireRole("student"); //check if the user has access tp the page
    $student = $_SESSION["user"];
    $error = flashGet("error");
    $success = flashGet("success");

    //check if the student already has an active booking (no checkout date means they're still living there)
    $query = "
        SELECT b.r_id AS Room_ID, r.capacity AS Capacity, r.bedding_status AS Bedding_Status, r.rate AS Rate, b.check_in_date AS Check_In
        FROM bookings b
        JOIN rooms r ON b.r_id = r.r_id
        WHERE b.u_id = :uid AND b.check_out_date IS NULL
        LIMIT 1
    ";
    try{
        $stmt = $pdo->prepare($query);
        $stmt->execute([":uid" => $student["id"]]);
        $booking = $stmt->fetch();
    }catch(PDOException $e){
        $booking = false;
        error_log($e->getMessage());
    }

    //if they don't have a room yet, grab every room that has no active booking so they can pick one
    if(!$booking){
        $query = "
            SELECT r.r_id, r.capacity, r.bedding_status, r.rate
            FROM rooms r
            WHERE NOT EXISTS (
                SELECT 1 FROM bookings b
                WHERE b.r_id = r.r_id AND b.check_out_date IS NULL
            )
        ";
        try{
            $stmt = $pdo->prepare($query);
            $stmt->execute();
            $availableRooms = $stmt->fetchAll();
        }catch(PDOException $e){
            $availableRooms = [];
            error_log($e->getMessage());
        }
    }

    include(INCLUDES_PATH."/header.php");
?>

<div class="dashboard-welcome">
    <h1>My Room</h1>
    <p>Overview Of Your Room Allocation</p>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <?php if($booking): ?>
        <!-- they already have a room, show the details card -->
        <div class="dashboard-grid">
            <div class="card">
                <h2>Room <?= htmlspecialchars($booking["Room_ID"]) ?></h2>
                <div class="info-row">
                    <span class="label">Block:</span>
                    <span class="value"><?= htmlspecialchars(substr($booking["Room_ID"], 0, 1)) ?></span>
                </div>
                <div class="info-row">
                    <span class="label">Capacity:</span>
                    <span class="value"><?= htmlspecialchars($booking["Capacity"]) ?> Beds Total</span>
                </div>
                <div class="info-row">
                    <span class="label">Bedding Status:</span>
                    <span class="value"><?= htmlspecialchars($booking["Bedding_Status"]) ?></span>
                </div>
                <div class="info-row">
                    <span class="label">Rate:</span>
                    <span class="value">GHS <?= number_format($booking["Rate"], 2) ?></span>
                </div>
                <div class="info-row">
                    <span class="label">Checked In:</span>
                    <span class="value"><?= htmlspecialchars($booking["Check_In"]) ?></span>
                </div>
            </div>
        </div>
    <?php else: ?>
        <!-- no room yet, list every available room so they can book one -->
        <div class="dashboard-grid">
            <?php if(empty($availableRooms)): ?>
                <p class="empty-note">No rooms are currently available. Check back later.</p>
            <?php else: ?>
                <?php foreach($availableRooms as $room): ?>
                    <div class="card">
                        <h2>Room <?= htmlspecialchars($room["r_id"]) ?></h2>
                        <div class="info-row">
                            <span class="label">Capacity:</span>
                            <span class="value"><?= htmlspecialchars($room["capacity"]) ?> Beds Total</span>
                        </div>
                        <div class="info-row">
                            <span class="label">Bedding Status:</span>
                            <span class="value"><?= htmlspecialchars($room["bedding_status"]) ?></span>
                        </div>
                        <div class="info-row">
                            <span class="label">Rate:</span>
                            <span class="value">GHS <?= number_format($room["rate"], 2) ?></span>
                        </div>
                        <div class="card-action">
                            <form action="<?= CONTROLLERS_URL ?>/RoomController.php" method="post">
                                <input type="hidden" name="action" value="book">
                                <input type="hidden" name="r_id" value="<?= htmlspecialchars($room["r_id"]) ?>">
                                <input type="submit" class="btn btn-primary btn-block" value="Book This Room">
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<?php
    include(INCLUDES_PATH."/footer.php");
?>