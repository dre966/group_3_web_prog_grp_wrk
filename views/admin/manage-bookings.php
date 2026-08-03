<?php
    require_once(__DIR__."/../../config/constants.php");
    $pageTitle = "Manage Bookings | Hostel Management App";
    requireLogin(); //check if the user has already logged in and allow access to the page based on that
    requireRole("admin"); //check if the user has access tp the page
    $error = flashGet("error");
    $success = flashGet("success");

    //every booking that's still active (no checkout date yet)
    $query = "
        SELECT b.booking_id, b.check_in_date, u.u_id, u.f_name, u.l_name, r.r_id, r.rate
        FROM bookings b
        JOIN users u ON u.u_id = b.u_id
        JOIN rooms r ON r.r_id = b.r_id
        WHERE b.check_out_date IS NULL
        ORDER BY b.check_in_date DESC
    ";
    try{
        $stmt = $pdo->prepare($query);
        $stmt->execute();
        $bookings = $stmt->fetchAll();
    }catch(PDOException $e){
        $bookings = [];
        error_log($e->getMessage());
    }

    //every payment, newest first, so admins can confirm or reject the pending ones
    $query = "
        SELECT p.payment_id, p.amount, p.status, p.receipt_path, p.submitted_at, u.f_name, u.l_name, p.r_id
        FROM payments p
        JOIN users u ON u.u_id = p.u_id
        ORDER BY p.submitted_at DESC
    ";
    try{
        $stmt = $pdo->prepare($query);
        $stmt->execute();
        $payments = $stmt->fetchAll();
    }catch(PDOException $e){
        $payments = [];
        error_log($e->getMessage());
    }

    include(INCLUDES_PATH."/header.php");
?>

<div class="dashboard-welcome">
    <h1>Manage Bookings</h1>
    <p>Track Active Room Bookings And Confirm Fee Payments</p>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <div class="card" style="margin-bottom: 1.5rem;">
        <h2>Active Bookings</h2>
        <?php if(empty($bookings)): ?>
            <p class="empty-note">No active bookings right now.</p>
        <?php else: ?>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Room</th>
                        <th>Rate</th>
                        <th>Checked In</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($bookings as $booking): ?>
                        <tr>
                            <td><?= htmlspecialchars($booking["f_name"]." ".$booking["l_name"]) ?></td>
                            <td><?= htmlspecialchars($booking["r_id"]) ?></td>
                            <td>GHS <?= number_format($booking["rate"], 2) ?></td>
                            <td><?= htmlspecialchars($booking["check_in_date"]) ?></td>
                            <td class="actions-cell">
                                <form action="<?= CONTROLLERS_URL ?>/AdminController.php" method="post" onsubmit="return confirm('Check out this student and free up the room?');">
                                    <input type="hidden" name="action" value="checkout_booking">
                                    <input type="hidden" name="booking_id" value="<?= $booking["booking_id"] ?>">
                                    <input type="submit" class="btn btn-small" value="Check Out">
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>

    <div class="card">
        <h2>Fee Payments</h2>
        <?php if(empty($payments)): ?>
            <p class="empty-note">No payments have been submitted yet.</p>
        <?php else: ?>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Room</th>
                        <th>Amount</th>
                        <th>Submitted</th>
                        <th>Receipt</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($payments as $payment): ?>
                        <tr>
                            <td><?= htmlspecialchars($payment["f_name"]." ".$payment["l_name"]) ?></td>
                            <td><?= htmlspecialchars($payment["r_id"]) ?></td>
                            <td>GHS <?= number_format($payment["amount"], 2) ?></td>
                            <td><?= htmlspecialchars($payment["submitted_at"]) ?></td>
                            <td><a href="<?= BASE_URL ?>/<?= htmlspecialchars($payment["receipt_path"]) ?>" target="_blank">View</a></td>
                            <td>
                                <?php if($payment["status"] == "confirmed"): ?>
                                    <span class="status-badge status-paid">Confirmed</span>
                                <?php elseif($payment["status"] == "rejected"): ?>
                                    <span class="status-badge status-overdue">Rejected</span>
                                <?php else: ?>
                                    <span class="status-badge status-pending">Pending</span>
                                <?php endif; ?>
                            </td>
                            <td class="actions-cell">
                                <?php if($payment["status"] == "pending"): ?>
                                    <form action="<?= CONTROLLERS_URL ?>/AdminController.php" method="post" class="inline-form">
                                        <input type="hidden" name="action" value="confirm_payment">
                                        <input type="hidden" name="payment_id" value="<?= $payment["payment_id"] ?>">
                                        <input type="submit" class="btn btn-small" value="Confirm">
                                    </form>
                                    <form action="<?= CONTROLLERS_URL ?>/AdminController.php" method="post" class="inline-form">
                                        <input type="hidden" name="action" value="reject_payment">
                                        <input type="hidden" name="payment_id" value="<?= $payment["payment_id"] ?>">
                                        <input type="submit" class="btn btn-small btn-danger" value="Reject">
                                    </form>
                                <?php else: ?>
                                    <span class="empty-note">—</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

<?php
    include(INCLUDES_PATH."/footer.php");
?>