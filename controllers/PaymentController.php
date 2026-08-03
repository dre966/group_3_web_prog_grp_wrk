<!-- This file is in charge of handling fee payment receipt uploads -->
<?php
    require_once(__DIR__. "/../config/constants.php");

    //Get the post values
    if($_SERVER["REQUEST_METHOD"] == "POST"){ //check if the file is being posted to or gotten
        $action = isset($_POST["action"]) ? $_POST["action"] : null;
    }else{
        header("Location: ".BASE_URL.ROUTE_HOME);
        exit;
    }

    //only a logged in student should ever hit this file
    $student = requireRole("student");

    if($action == "upload"){
        //find their active booking first, since a payment needs a room to belong to
        $query = "SELECT r.r_id AS Room_ID, r.rate AS Rate FROM bookings b JOIN rooms r ON b.r_id = r.r_id WHERE b.u_id = :uid AND b.check_out_date IS NULL LIMIT 1";
        try{
            $stmt = $pdo->prepare($query);
            $stmt->execute([":uid" => $student["id"]]);
            $booking = $stmt->fetch();
        }catch(PDOException $e){
            $booking = false;
        }

        if(!$booking){
            flashSet("error", "You need a room before you can submit a payment.");
            header("Location: ".BASE_URL."/views/student/pay-fee.php");
            exit;
        }

        //check the file actually made it here without errors
        if(!isset($_FILES["receipt"]) || $_FILES["receipt"]["error"] !== UPLOAD_ERR_OK){
            flashSet("error", "Please choose a receipt file to upload.");
            header("Location: ".BASE_URL."/views/student/pay-fee.php");
            exit;
        }

        //only allow the file types we actually want people uploading
        $allowedTypes = ["jpg", "jpeg", "png", "pdf"];
        $ext = strtolower(pathinfo($_FILES["receipt"]["name"], PATHINFO_EXTENSION));
        if(!in_array($ext, $allowedTypes)){
            flashSet("error", "Only JPG, PNG or PDF files are allowed.");
            header("Location: ".BASE_URL."/views/student/pay-fee.php");
            exit;
        }

        //give it a name that can't collide with anyone else's upload
        $uploadDir = ROOT_PATH . "/uploads/receipts";
        if(!is_dir($uploadDir)){
            mkdir($uploadDir, 0775, true);
        }
        $fileName = "receipt_" . $student["id"] . "_" . time() . "." . $ext;
        $destination = $uploadDir . "/" . $fileName;

        if(!move_uploaded_file($_FILES["receipt"]["tmp_name"], $destination)){
            flashSet("error", "Something went wrong saving your receipt. Try again.");
            header("Location: ".BASE_URL."/views/student/pay-fee.php");
            exit;
        }

        //store just the relative path so we're not tied to this machine's folder structure
        $relativePath = "uploads/receipts/" . $fileName;

        $query = "INSERT INTO payments (u_id, r_id, amount, receipt_path) VALUES (:uid, :rid, :amount, :path)";
        try{
            $stmt = $pdo->prepare($query);
            $stmt->execute([
                ":uid" => $student["id"],
                ":rid" => $booking["Room_ID"],
                ":amount" => $booking["Rate"],
                ":path" => $relativePath
            ]);

            flashSet("success", "Receipt uploaded! Awaiting confirmation from the admin.");
            header("Location: ".BASE_URL."/views/student/pay-fee.php");
        }catch(PDOException $e){
            $msg = isdevmode() ? $e->getMessage() : "";
            flashSet("error", "Something Went Wrong. Try Again"." $msg");
            header("Location: ".BASE_URL."/views/student/pay-fee.php");
        }
    }else{
        flashSet("error", "Unknown action.");
        header("Location: ".BASE_URL."/views/student/pay-fee.php");
    }
?>