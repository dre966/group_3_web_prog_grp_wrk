<?php
    require_once(__DIR__."/../../config/constants.php");
    $pageTitle = "Manage Rooms | Hostel Management App";
    requireLogin(); //check if the user has already logged in and allow access to the page based on that
    requireRole("admin"); //check if the user has access tp the page
    $error = flashGet("error");
    $success = flashGet("success");

    //grab every room along with whoever currently occupies it (if anyone)
    $query = "
        SELECT r.r_id, r.capacity, r.bedding_status, r.rate,
               u.u_id AS occupant_id, u.f_name AS occupant_first, u.l_name AS occupant_last
        FROM rooms r
        LEFT JOIN bookings b ON b.r_id = r.r_id AND b.check_out_date IS NULL
        LEFT JOIN users u ON u.u_id = b.u_id
        ORDER BY r.r_id
    ";
    try{
        $stmt = $pdo->prepare($query);
        $stmt->execute();
        $rooms = $stmt->fetchAll();
    }catch(PDOException $e){
        $rooms = [];
        error_log($e->getMessage());
    }

    //if an edit link was clicked, pull that one room's details to prefill the form
    $editRoom = null;
    if(isset($_GET["edit"])){
        foreach($rooms as $room){
            if($room["r_id"] == $_GET["edit"]){
                $editRoom = $room;
                break;
            }
        }
    }

    $beddingOptions = ["Complete", "Partial", "Needs Replacement"];

    include(INCLUDES_PATH."/header.php");
?>

<div class="dashboard-welcome">
    <h1>Manage Rooms</h1>
    <p>Add, Update, Or Remove Rooms From The Hostel</p>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <div class="card" style="margin-bottom: 1.5rem;">
        <h2><?= $editRoom ? "Edit Room ".htmlspecialchars($editRoom["r_id"]) : "Add A New Room" ?></h2>
        <form action="<?= CONTROLLERS_URL ?>/AdminController.php" method="post" class="inline-form">
            <input type="hidden" name="action" value="<?= $editRoom ? "update_room" : "add_room" ?>">

            <fieldset>
                <label for="r_id">Room ID</label>
                <input type="text" name="r_id" id="r_id" class="txt-input" maxlength="10"
                       value="<?= $editRoom ? htmlspecialchars($editRoom["r_id"]) : "" ?>"
                       <?= $editRoom ? "readonly" : "" ?> required>
            </fieldset>
            <fieldset>
                <label for="capacity">Capacity (Beds)</label>
                <input type="number" name="capacity" id="capacity" class="txt-input" min="1"
                       value="<?= $editRoom ? htmlspecialchars($editRoom["capacity"]) : "" ?>" required>
            </fieldset>
            <fieldset>
                <label for="bedding_status">Bedding Status</label>
                <select name="bedding_status" id="bedding_status" required>
                    <?php foreach($beddingOptions as $option): ?>
                        <option value="<?= $option ?>" <?= ($editRoom && $editRoom["bedding_status"] == $option) ? "selected" : "" ?>><?= $option ?></option>
                    <?php endforeach; ?>
                </select>
            </fieldset>
            <fieldset>
                <label for="rate">Rate (GHS)</label>
                <input type="number" name="rate" id="rate" class="txt-input" min="0" step="0.01"
                       value="<?= $editRoom ? htmlspecialchars($editRoom["rate"]) : "" ?>" required>
            </fieldset>

            <input type="submit" class="btn btn-primary" value="<?= $editRoom ? "Save Changes" : "Add Room" ?>">
            <?php if($editRoom): ?>
                <a href="<?= BASE_URL ?>/views/admin/manage-rooms.php" class="btn">Cancel</a>
            <?php endif; ?>
        </form>
    </div>

    <div class="card">
        <h2>All Rooms</h2>
        <?php if(empty($rooms)): ?>
            <p class="empty-note">No rooms have been added yet.</p>
        <?php else: ?>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Room</th>
                        <th>Capacity</th>
                        <th>Bedding Status</th>
                        <th>Rate</th>
                        <th>Occupant</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($rooms as $room): ?>
                        <tr>
                            <td><?= htmlspecialchars($room["r_id"]) ?></td>
                            <td><?= htmlspecialchars($room["capacity"]) ?></td>
                            <td><?= htmlspecialchars($room["bedding_status"]) ?></td>
                            <td>GHS <?= number_format($room["rate"], 2) ?></td>
                            <td>
                                <?php if($room["occupant_id"]): ?>
                                    <span class="status-badge status-paid"><?= htmlspecialchars($room["occupant_first"]." ".$room["occupant_last"]) ?></span>
                                <?php else: ?>
                                    <span class="status-badge status-pending">Vacant</span>
                                <?php endif; ?>
                            </td>
                            <td class="actions-cell">
                                <a href="<?= BASE_URL ?>/views/admin/manage-rooms.php?edit=<?= urlencode($room["r_id"]) ?>" class="btn btn-small">Edit</a>
                                <form action="<?= CONTROLLERS_URL ?>/AdminController.php" method="post" onsubmit="return confirm('Delete room <?= htmlspecialchars($room["r_id"]) ?>?');">
                                    <input type="hidden" name="action" value="delete_room">
                                    <input type="hidden" name="r_id" value="<?= htmlspecialchars($room["r_id"]) ?>">
                                    <input type="submit" class="btn btn-small btn-danger" value="Delete">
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