<!-- This file is in charge of handling room bookings for students -->
<?php
    require_once(__DIR__. "/../config/constants.php");

    //Get the post values
    if($_SERVER["REQUEST_METHOD"] == "POST"){ //check if the file is being posted to or gotten
        $action = isset($_POST["action"]) ? $_POST["action"] : null;
        $r_id = isset($_POST["r_id"]) ? $_POST["r_id"] : null;
    }else{
        header("Location: ".BASE_URL.ROUTE_HOME);
        exit;
    }

    //only a logged in student should ever hit this file
    $student = requireRole("student");

    //interact with database depending on action
    if($action == "book"){
        //make sure the room hasn't been taken by someone else between them loading the page and clicking book
        $checkQuery = "SELECT 1 FROM bookings WHERE r_id = :rid AND check_out_date IS NULL";
        try{
            $stmt = $pdo->prepare($checkQuery);
            $stmt->execute([":rid" => $r_id]);
            $taken = $stmt->fetch();

            if($taken){
                flashSet("error", "Sorry, that room was just taken. Please pick another.");
                header("Location: ".BASE_URL."/views/student/my-room.php");
                exit;
            }

            //prepare the query so it never gets executed raw, preventing SQLi
            $query = "INSERT INTO bookings (u_id, r_id, check_in_date) VALUES (:uid, :rid, CURDATE())";
            $stmt = $pdo->prepare($query);
            $stmt->execute([":uid" => $student["id"], ":rid" => $r_id]);

            flashSet("success", "Room booked successfully!");
            header("Location: ".BASE_URL."/views/student/my-room.php");
        }catch(PDOException $e){
            $msg = isdevmode() ? $e->getMessage() : "";
            flashSet("error", "Something Went Wrong. Try Again"." $msg");
            header("Location: ".BASE_URL."/views/student/my-room.php");
        }
    }else{
        flashSet("error", "Unknown action.");
        header("Location: ".BASE_URL."/views/student/my-room.php");
    }
?>