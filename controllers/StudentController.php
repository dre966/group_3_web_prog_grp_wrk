<?php
    require_once(__DIR__."/../config/constants.php");
    header('Content-Type: application/json'); //so it knows to expect a json and return its echoes in json form
    //Get the post values
    if($_SERVER["REQUEST_METHOD"] == "POST"){ //check if the file is being posted to or gotten
        $action =  isset($_POST["action"]) ? $_POST["action"] : null;
        $uid = isset($_POST["uid"]) ? $_POST["uid"] : null;
    }else{
        return json_encode(['status'=>'false','msg'=>'fuck off']);
    }

    function getroomdetails($uid){
        global $pdo;

        //default room details
        $roomDetails = [
            'has_assignments' => false,
            'room_number' => 'N/A',
            'block_number' => 'N/A',
            'room_capacity' => 0,
            'rate' => 0.00,
            'payment_status' => 'Pending'
        ];

        //query time
        try{
            $query = "
            SELECT b.r_id AS Room_ID, r.capacity AS Capacity, r.rate AS Rate
            FROM bookings b
            JOIN rooms r ON b.r_id = r.r_id
            WHERE b.u_id = :uid AND check_out_date IS NULL
            LIMIT 1
            ";
            $stmt = $pdo->prepare($query);
            $stmt->execute([":uid"=>$uid]);
            $booking = $stmt->fetch();

            //filling in the results into the default statements
            if($booking){
                $roomDetails["rate"] = $booking["Rate"];
                $roomDetails['has_assignments'] = true; //because booking returned a value
                $roomDetails['room_number'] = $booking["Room_ID"];
                $roomDetails["block_number"] = "Block "  . substr($booking["Room_ID"],0,1);
                $roomDetails['room_capacity'] = $booking["Capacity"];
            }
            return json_encode(["status"=>"ok", "msg"=>$roomDetails]);
        } catch(PDOException $e){
            return json_encode(["status"=>"false", "msg"=> isdevmode() ?$e->getMessage() : "Something Went Wrong"]);
        }
    }



    //routing logic. if someone posts to this file and the action is known, it will be executed and returned
    if($action == "getroomdetails"){
        echo getroomdetails($uid);
    }else{
        echo json_encode(["status"=>"false", "msg"=>"unknown action"]);
    }
?>