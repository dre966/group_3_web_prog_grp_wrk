<?php
    require_once(__DIR__."/../../config/constants.php");
    $pageTitle = "Pay Fee | Hostel Management App";
    requireLogin(); //check if the user has already logged in and allow access to the page based on that
    requireRole("student"); //check if the user has access tp the page
    $student = $_SESSION["user"];
    $error = flashGet("error");
    $success = flashGet("success");

    //they need a room before there's even a fee to pay
    $query = "
        SELECT b.r_id AS Room_ID, r.rate AS Rate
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

    //if they have a room, check the latest payment they submitted for it (if any)
    $payment = false;
    if($booking){
        $query = "
            SELECT status, receipt_path, submitted_at
            FROM payments
            WHERE u_id = :uid AND r_id = :rid
            ORDER BY submitted_at DESC
            LIMIT 1
        ";
        try{
            $stmt = $pdo->prepare($query);
            $stmt->execute([":uid" => $student["id"], ":rid" => $booking["Room_ID"]]);
            $payment = $stmt->fetch();
        }catch(PDOException $e){
            $payment = false;
            error_log($e->getMessage());
        }
    }

    //work out what to actually show them based on the latest payment status
    $status = "pending"; //no payment submitted yet
    if($payment){
        $status = $payment["status"];
    }

    include(INCLUDES_PATH."/header.php");
?>

<div class="dashboard-welcome">
    <h1>Pay Fee</h1>
    <p>Upload Your Payment Receipt For Confirmation</p>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <?php if(!$booking): ?>
        <!-- no room, so nothing to pay for yet -->
        <div class="dashboard-grid">
            <div class="card">
                <h2>Fee Payment Status</h2>
                <p class="empty-note">You need a room before you can pay a fee.</p>
                <div class="card-action">
                    <a href="<?= BASE_URL ?>/views/student/my-room.php" class="btn">Request a Room</a>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="dashboard-grid">
            <div class="card">
                <h2>Fee Payment Status</h2>

                <?php if($status == "confirmed"): ?>
                    <div class="status-badge status-paid">Paid</div>
                <?php elseif($status == "rejected"): ?>
                    <div class="status-badge status-overdue">Rejected - Please Resubmit</div>
                <?php else: ?>
                    <div class="status-badge status-pending">
                        <?= $payment ? "Awaiting Confirmation" : "Pending" ?>
                    </div>
                <?php endif; ?>

                <div class="info-row" style="margin-top:15px;">
                    <span class="label">Room Rate (Amount Due):</span>
                    <span class="value">GHS <?= number_format($booking["Rate"], 2) ?></span>
                </div>

                <?php if($payment && $status != "rejected"): ?>
                    <div class="info-row">
                        <span class="label">Receipt Submitted:</span>
                        <span class="value"><?= htmlspecialchars($payment["submitted_at"]) ?></span>
                    </div>
                <?php endif; ?>

                <?php if($status != "confirmed"): ?>
                    <!-- let them upload a receipt if they haven't paid yet, or if it got rejected -->
                    <div class="card-action">
                        <form action="<?= CONTROLLERS_URL ?>/PaymentController.php" method="post" enctype="multipart/form-data">
                            <input type="hidden" name="action" value="upload">
                            <fieldset>
                                <label for="receipt">Payment Receipt (JPG, PNG or PDF)</label>
                                <input type="file" name="receipt" id="receipt" accept=".jpg,.jpeg,.png,.pdf" required>
                            </fieldset>
                            <input type="submit" class="btn btn-primary btn-block" value="Upload Receipt / Pay">
                        </form>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php
    include(INCLUDES_PATH."/footer.php");
?>