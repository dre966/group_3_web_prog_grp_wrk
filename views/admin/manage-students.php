<?php
    require_once(__DIR__."/../../config/constants.php");
    $pageTitle = "Manage Students | Hostel Management App";
    requireLogin(); //check if the user has already logged in and allow access to the page based on that
    requireRole("admin"); //check if the user has access tp the page
    $error = flashGet("error");
    $success = flashGet("success");

    //grab every student along with their current room (if any) and their latest payment status
    $query = "
        SELECT u.u_id, u.f_name, u.l_name, u.email,
               b.r_id AS room_id,
               p.status AS payment_status
        FROM users u
        LEFT JOIN bookings b ON b.u_id = u.u_id AND b.check_out_date IS NULL
        LEFT JOIN payments p ON p.payment_id = (
            SELECT payment_id FROM payments
            WHERE u_id = u.u_id
            ORDER BY submitted_at DESC
            LIMIT 1
        )
        WHERE u.role = 'student'
        ORDER BY u.l_name, u.f_name
    ";
    try{
        $stmt = $pdo->prepare($query);
        $stmt->execute();
        $students = $stmt->fetchAll();
    }catch(PDOException $e){
        $students = [];
        error_log($e->getMessage());
    }

    //every vacant room, so the assign/transfer dropdown only ever offers rooms that are actually free
    $query = "
        SELECT r.r_id
        FROM rooms r
        WHERE NOT EXISTS (
            SELECT 1 FROM bookings b
            WHERE b.r_id = r.r_id AND b.check_out_date IS NULL
        )
        ORDER BY r.r_id
    ";
    try{
        $stmt = $pdo->prepare($query);
        $stmt->execute();
        $vacantRooms = $stmt->fetchAll();
    }catch(PDOException $e){
        $vacantRooms = [];
        error_log($e->getMessage());
    }

    //if an edit link was clicked, pull that one student's details to prefill the form
    $editStudent = null;
    if(isset($_GET["edit"])){
        foreach($students as $student){
            if($student["u_id"] == $_GET["edit"]){
                $editStudent = $student;
                break;
            }
        }
    }

    include(INCLUDES_PATH."/header.php");
?>

<div class="dashboard-welcome">
    <h1>Manage Students</h1>
    <p>Register, Update, Or Remove Student Accounts</p>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <div class="card" style="margin-bottom: 1.5rem;">
        <h2><?= $editStudent ? "Edit Student" : "Register A New Student" ?></h2>
        <form action="<?= CONTROLLERS_URL ?>/AdminController.php" method="post" class="inline-form">
            <input type="hidden" name="action" value="<?= $editStudent ? "update_student" : "add_student" ?>">
            <?php if($editStudent): ?>
                <input type="hidden" name="u_id" value="<?= htmlspecialchars($editStudent["u_id"]) ?>">
            <?php endif; ?>

            <fieldset>
                <label for="first_name">First Name</label>
                <input type="text" name="first_name" id="first_name" class="txt-input"
                       value="<?= $editStudent ? htmlspecialchars($editStudent["f_name"]) : "" ?>" required>
            </fieldset>
            <fieldset>
                <label for="last_name">Last Name</label>
                <input type="text" name="last_name" id="last_name" class="txt-input"
                       value="<?= $editStudent ? htmlspecialchars($editStudent["l_name"]) : "" ?>" required>
            </fieldset>
            <fieldset>
                <label for="email">Email</label>
                <input type="email" name="email" id="email" class="txt-input"
                       value="<?= $editStudent ? htmlspecialchars($editStudent["email"]) : "" ?>" required>
            </fieldset>
            <?php if(!$editStudent): ?>
                <fieldset>
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" class="txt-input" required>
                </fieldset>
            <?php endif; ?>

            <input type="submit" class="btn btn-primary" value="<?= $editStudent ? "Save Changes" : "Register Student" ?>">
            <?php if($editStudent): ?>
                <a href="<?= BASE_URL ?>/views/admin/manage-students.php" class="btn">Cancel</a>
            <?php endif; ?>
        </form>
    </div>

    <div class="card">
        <h2>All Students</h2>
        <?php if(empty($students)): ?>
            <p class="empty-note">No students have registered yet.</p>
        <?php else: ?>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Room</th>
                        <th>Payment Status</th>
                        <th>Assign / Transfer Room</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($students as $student): ?>
                        <tr>
                            <td><?= htmlspecialchars($student["f_name"]." ".$student["l_name"]) ?></td>
                            <td><?= htmlspecialchars($student["email"]) ?></td>
                            <td><?= $student["room_id"] ? htmlspecialchars($student["room_id"]) : "—" ?></td>
                            <td>
                                <?php if($student["payment_status"] == "confirmed"): ?>
                                    <span class="status-badge status-paid">Paid</span>
                                <?php elseif($student["payment_status"] == "rejected"): ?>
                                    <span class="status-badge status-overdue">Rejected</span>
                                <?php elseif($student["payment_status"] == "pending"): ?>
                                    <span class="status-badge status-pending">Pending</span>
                                <?php else: ?>
                                    <span class="status-badge status-pending">No Payment</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <form action="<?= CONTROLLERS_URL ?>/AdminController.php" method="post" class="inline-form">
                                    <input type="hidden" name="action" value="assign_room">
                                    <input type="hidden" name="u_id" value="<?= htmlspecialchars($student["u_id"]) ?>">
                                    <select name="r_id" required>
                                        <option value="">Choose a room…</option>
                                        <?php if($student["room_id"]): ?>
                                            <option value="<?= htmlspecialchars($student["room_id"]) ?>">Keep <?= htmlspecialchars($student["room_id"]) ?></option>
                                        <?php endif; ?>
                                        <?php foreach($vacantRooms as $room): ?>
                                            <option value="<?= htmlspecialchars($room["r_id"]) ?>"><?= htmlspecialchars($room["r_id"]) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <input type="submit" class="btn btn-small" value="<?= $student["room_id"] ? "Transfer" : "Assign" ?>">
                                </form>
                            </td>
                            <td class="actions-cell">
                                <a href="<?= BASE_URL ?>/views/admin/manage-students.php?edit=<?= $student["u_id"] ?>" class="btn btn-small">Edit</a>
                                <form action="<?= CONTROLLERS_URL ?>/AdminController.php" method="post" onsubmit="return confirm('Remove <?= htmlspecialchars($student["f_name"]) ?>?');">
                                    <input type="hidden" name="action" value="delete_student">
                                    <input type="hidden" name="u_id" value="<?= $student["u_id"] ?>">
                                    <input type="submit" class="btn btn-small btn-danger" value="Remove">
                                </form>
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