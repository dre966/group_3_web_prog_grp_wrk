<!-- This file is in charge of handling all admin CRUD actions (rooms, students, bookings, payments) -->
<?php
    require_once(__DIR__. "/../config/constants.php");

    //Get the post values
    if($_SERVER["REQUEST_METHOD"] == "POST"){ //check if the file is being posted to or gotten
        $action = isset($_POST["action"]) ? $_POST["action"] : null;
    }else{
        header("Location: ".BASE_URL.ROUTE_HOME);
        exit;
    }

    //only a logged in admin should ever hit this file
    $admin = requireRole("admin");

    //grouping actions by which page they should bounce back to, since this file handles all admin CRUD
    $roomActions = ["add_room", "update_room", "delete_room"];
    $studentActions = ["add_student", "update_student", "delete_student", "assign_room"];
    $bookingActions = ["checkout_booking", "confirm_payment", "reject_payment"];

    if(in_array($action, $roomActions)){
        $redirect = BASE_URL."/views/admin/manage-rooms.php";
    }elseif(in_array($action, $studentActions)){
        $redirect = BASE_URL."/views/admin/manage-students.php";
    }elseif(in_array($action, $bookingActions)){
        $redirect = BASE_URL."/views/admin/manage-bookings.php";
    }else{
        flashSet("error", "Unknown action.");
        header("Location: ".BASE_URL."/views/admin/dashboard.php");
        exit;
    }

    //interact with database depending on action
    if($action == "add_room"){
        $r_id = isset($_POST["r_id"]) ? trim($_POST["r_id"]) : null;
        $capacity = isset($_POST["capacity"]) ? $_POST["capacity"] : null;
        $bedding_status = isset($_POST["bedding_status"]) ? $_POST["bedding_status"] : null;
        $rate = isset($_POST["rate"]) ? $_POST["rate"] : null;

        if(!$r_id || !$capacity || !$bedding_status || !$rate){
            flashSet("error", "Please fill in every field to add a room.");
            header("Location: $redirect");
            exit;
        }

        $query = "INSERT INTO rooms (r_id, capacity, bedding_status, rate) VALUES (:rid, :cap, :bed, :rate)";
        try{
            $stmt = $pdo->prepare($query);
            $stmt->execute([":rid" => $r_id, ":cap" => $capacity, ":bed" => $bedding_status, ":rate" => $rate]);
            flashSet("success", "Room $r_id added.");
        }catch(PDOException $e){
            $msg = isdevmode() ? $e->getMessage() : "";
            if($e->getCode() == '23000'){
                flashSet("error", "A room with that ID already exists."." $msg");
            }else{
                error_log($e->getMessage());
                flashSet("error", "Something Went Wrong. Try Again"." $msg");
            }
        }
        header("Location: $redirect");

    }elseif($action == "update_room"){
        $r_id = isset($_POST["r_id"]) ? $_POST["r_id"] : null;
        $capacity = isset($_POST["capacity"]) ? $_POST["capacity"] : null;
        $bedding_status = isset($_POST["bedding_status"]) ? $_POST["bedding_status"] : null;
        $rate = isset($_POST["rate"]) ? $_POST["rate"] : null;

        if(!$r_id || !$capacity || !$bedding_status || !$rate){
            flashSet("error", "Please fill in every field to update a room.");
            header("Location: $redirect");
            exit;
        }

        $query = "UPDATE rooms SET capacity = :cap, bedding_status = :bed, rate = :rate WHERE r_id = :rid";
        try{
            $stmt = $pdo->prepare($query);
            $stmt->execute([":cap" => $capacity, ":bed" => $bedding_status, ":rate" => $rate, ":rid" => $r_id]);
            flashSet("success", "Room $r_id updated.");
        }catch(PDOException $e){
            $msg = isdevmode() ? $e->getMessage() : "";
            error_log($e->getMessage());
            flashSet("error", "Something Went Wrong. Try Again"." $msg");
        }
        header("Location: $redirect");

    }elseif($action == "delete_room"){
        $r_id = isset($_POST["r_id"]) ? $_POST["r_id"] : null;

        if(!$r_id){
            flashSet("error", "No room specified.");
            header("Location: $redirect");
            exit;
        }

        //don't let a room get deleted while someone is still living in it
        $checkQuery = "SELECT 1 FROM bookings WHERE r_id = :rid AND check_out_date IS NULL";
        try{
            $stmt = $pdo->prepare($checkQuery);
            $stmt->execute([":rid" => $r_id]);
            $occupied = $stmt->fetch();

            if($occupied){
                flashSet("error", "That room is currently occupied. Check the student out first.");
                header("Location: $redirect");
                exit;
            }

            $query = "DELETE FROM rooms WHERE r_id = :rid";
            $stmt = $pdo->prepare($query);
            $stmt->execute([":rid" => $r_id]);
            flashSet("success", "Room $r_id deleted.");
        }catch(PDOException $e){
            $msg = isdevmode() ? $e->getMessage() : "";
            error_log($e->getMessage());
            flashSet("error", "Something Went Wrong. Try Again"." $msg");
        }
        header("Location: $redirect");

    }elseif($action == "add_student"){
        $f_name = isset($_POST["first_name"]) ? $_POST["first_name"] : null;
        $l_name = isset($_POST["last_name"]) ? $_POST["last_name"] : null;
        $email = isset($_POST["email"]) ? $_POST["email"] : null;
        $password = isset($_POST["password"]) ? $_POST["password"] : null;

        if(!$f_name || !$l_name || !$email || !$password){
            flashSet("error", "Please fill in every field to add a student.");
            header("Location: $redirect");
            exit;
        }

        $hash_pass = password_hash($password, PASSWORD_DEFAULT);
        $query = "INSERT INTO users (f_name, l_name, email, password, role) VALUES (:fn, :ln, :em, :pw, 'student')";
        try{
            $stmt = $pdo->prepare($query);
            $stmt->execute([":fn" => $f_name, ":ln" => $l_name, ":em" => $email, ":pw" => $hash_pass]);
            flashSet("success", "Student added.");
        }catch(PDOException $e){
            $msg = isdevmode() ? $e->getMessage() : "";
            if($e->getCode() == '23000'){
                flashSet("error", "A user with that email already exists."." $msg");
            }else{
                error_log($e->getMessage());
                flashSet("error", "Something Went Wrong. Try Again"." $msg");
            }
        }
        header("Location: $redirect");

    }elseif($action == "update_student"){
        $u_id = isset($_POST["u_id"]) ? $_POST["u_id"] : null;
        $f_name = isset($_POST["first_name"]) ? $_POST["first_name"] : null;
        $l_name = isset($_POST["last_name"]) ? $_POST["last_name"] : null;
        $email = isset($_POST["email"]) ? $_POST["email"] : null;

        if(!$u_id || !$f_name || !$l_name || !$email){
            flashSet("error", "Please fill in every field to update a student.");
            header("Location: $redirect");
            exit;
        }

        $query = "UPDATE users SET f_name = :fn, l_name = :ln, email = :em WHERE u_id = :uid AND role = 'student'";
        try{
            $stmt = $pdo->prepare($query);
            $stmt->execute([":fn" => $f_name, ":ln" => $l_name, ":em" => $email, ":uid" => $u_id]);
            flashSet("success", "Student updated.");
        }catch(PDOException $e){
            $msg = isdevmode() ? $e->getMessage() : "";
            if($e->getCode() == '23000'){
                flashSet("error", "A user with that email already exists."." $msg");
            }else{
                error_log($e->getMessage());
                flashSet("error", "Something Went Wrong. Try Again"." $msg");
            }
        }
        header("Location: $redirect");

    }elseif($action == "delete_student"){
        $u_id = isset($_POST["u_id"]) ? $_POST["u_id"] : null;

        if(!$u_id){
            flashSet("error", "No student specified.");
            header("Location: $redirect");
            exit;
        }

        //bookings and payments cascade automatically per the FK constraints in database.sql
        $query = "DELETE FROM users WHERE u_id = :uid AND role = 'student'";
        try{
            $stmt = $pdo->prepare($query);
            $stmt->execute([":uid" => $u_id]);
            flashSet("success", "Student removed.");
        }catch(PDOException $e){
            $msg = isdevmode() ? $e->getMessage() : "";
            error_log($e->getMessage());
            flashSet("error", "Something Went Wrong. Try Again"." $msg");
        }
        header("Location: $redirect");

    }elseif($action == "assign_room"){
        $u_id = isset($_POST["u_id"]) ? $_POST["u_id"] : null;
        $r_id = isset($_POST["r_id"]) ? $_POST["r_id"] : null;

        if(!$u_id || !$r_id){
            flashSet("error", "Please choose a student and a room.");
            header("Location: $redirect");
            exit;
        }

        try{
            //make sure the room isn't already taken by someone else
            $checkQuery = "SELECT 1 FROM bookings WHERE r_id = :rid AND check_out_date IS NULL AND u_id != :uid";
            $stmt = $pdo->prepare($checkQuery);
            $stmt->execute([":rid" => $r_id, ":uid" => $u_id]);
            $taken = $stmt->fetch();

            if($taken){
                flashSet("error", "That room is already occupied by another student.");
                header("Location: $redirect");
                exit;
            }

            $pdo->beginTransaction();

            //if the student already has an active booking, this is a transfer - close the old one out first
            $closeQuery = "UPDATE bookings SET check_out_date = CURDATE() WHERE u_id = :uid AND check_out_date IS NULL";
            $stmt = $pdo->prepare($closeQuery);
            $stmt->execute([":uid" => $u_id]);

            $insertQuery = "INSERT INTO bookings (u_id, r_id, check_in_date) VALUES (:uid, :rid, CURDATE())";
            $stmt = $pdo->prepare($insertQuery);
            $stmt->execute([":uid" => $u_id, ":rid" => $r_id]);

            $pdo->commit();
            flashSet("success", "Room $r_id assigned.");
        }catch(PDOException $e){
            $pdo->rollBack();
            $msg = isdevmode() ? $e->getMessage() : "";
            error_log($e->getMessage());
            flashSet("error", "Something Went Wrong. Try Again"." $msg");
        }
        header("Location: $redirect");

    }elseif($action == "checkout_booking"){
        $booking_id = isset($_POST["booking_id"]) ? $_POST["booking_id"] : null;

        if(!$booking_id){
            flashSet("error", "No booking specified.");
            header("Location: $redirect");
            exit;
        }

        $query = "UPDATE bookings SET check_out_date = CURDATE() WHERE booking_id = :bid AND check_out_date IS NULL";
        try{
            $stmt = $pdo->prepare($query);
            $stmt->execute([":bid" => $booking_id]);
            flashSet("success", "Student checked out. The room is now free.");
        }catch(PDOException $e){
            $msg = isdevmode() ? $e->getMessage() : "";
            error_log($e->getMessage());
            flashSet("error", "Something Went Wrong. Try Again"." $msg");
        }
        header("Location: $redirect");

    }elseif($action == "confirm_payment" || $action == "reject_payment"){
        $payment_id = isset($_POST["payment_id"]) ? $_POST["payment_id"] : null;
        $status = ($action == "confirm_payment") ? "confirmed" : "rejected";

        if(!$payment_id){
            flashSet("error", "No payment specified.");
            header("Location: $redirect");
            exit;
        }

        $query = "UPDATE payments SET status = :status WHERE payment_id = :pid";
        try{
            $stmt = $pdo->prepare($query);
            $stmt->execute([":status" => $status, ":pid" => $payment_id]);
            flashSet("success", "Payment marked as $status.");
        }catch(PDOException $e){
            $msg = isdevmode() ? $e->getMessage() : "";
            error_log($e->getMessage());
            flashSet("error", "Something Went Wrong. Try Again"." $msg");
        }
        header("Location: $redirect");
    }
?>