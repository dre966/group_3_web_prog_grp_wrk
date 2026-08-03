 <!-- This file is in charge of authenticating users and redirecting them to thier respective destination  -->
<?php
    require_once(__DIR__. "/../config/constants.php");

    //Get the post values
    if($_SERVER["REQUEST_METHOD"] == "POST"){ //check if the file is being posted to or gotten
        //get the variables required regardless of the action
        $action = isset($_POST["action"]) ? $_POST["action"] : null;
        $f_name = isset($_POST["first_name"]) ? $_POST["first_name"] : null;
        $l_name = isset($_POST["last_name"]) ? $_POST["last_name"] : null;
        $email = isset($_POST["email"]) ? $_POST["email"] : null;
        $password = isset($_POST["password"]) ? $_POST["password"] : null;
        $hash_pass = password_hash($password, PASSWORD_DEFAULT);
        $remember = isset($_POST["remember"]) ? $_POST["remember"] : null;
        $role = "student"; //only students use this endpoint
        echo $action;
    }else{
        session_destroy();
        header("Location: ".BASE_URL . ROUTE_HOME);
    }

    //interact with database depending on action
    if($action == "register"){
        //prepare the query so it never gets executed raw, preventing SQLi
        $query = "INSERT INTO users (f_name, l_name, email,password, role) VALUES (:fn, :ln, :em,:pw, :rl);";
        try{
            $stmt = $pdo->prepare($query);
            $stmt->execute([":fn"=>$f_name,":ln"=>$l_name, ":em"=>$email, ":pw"=>$hash_pass, ":rl"=>$role]);
            
            //save session info and redirect to dashboard
            $_SESSION["user"] = [
                'id' => $pdo->lastInsertId(),
                'first_name' => $f_name,
                'last_name' => $l_name,
                'email' => $email,
                'role' => $role
            ];
            header("Location: ".BASE_URL."/views/$role/dashboard.php");
        }catch(PDOException $e){
            $msg = "";
            if(isdevmode()){
                $msg = $e->getMessage();
            };
            if($e->getCode() == '23000'){
                flashSet("error", "User Already Exists. Please Login."." $msg");
                header("Location: ".BASE_URL.ROUTE_REGISTER);
            }else{
                error_log($e->getMessage());
            
                flashSet("error","Something Went Wrong. Try Again"." $msg");
                header("Location: ".BASE_URL.ROUTE_REGISTER);
            }
        }
        
    }elseif($action == "login"){
        
        $query = "SELECT u_id, f_name, l_name, email, role, password FROM users WHERE email=:em";
        try{
            $stmt = $pdo->prepare($query);
            $stmt->execute([":em"=>$email]);
            $user = $stmt->fetch();
            
            //verify the user, save session info and move to next page
            if($user && password_verify($password, $user["password"])){
                $_SESSION["user"] = [
                        'id' => $user["u_id"],
                        'first_name' => $user["f_name"],
                        'last_name' => $user["l_name"],
                        'email' => $user["email"],
                        'role' => $user["role"]
                    ];
                //remember user
                if($remember){
                    $params = session_get_cookie_params();
                    setcookie(
                        session_name(),
                        session_id(),
                        time() + (30 * 24 * 60 * 60), // 30 days
                        $params["path"],
                        $params["domain"],
                        $params["secure"],
                        $params["httponly"]
                    );
                }
                header("Location: ". BASE_URL . "/views/" . $user["role"] ."/dashboard.php");
            }else{
                flashSet("error","Invalid email or password");
                header("Location: ".BASE_URL.ROUTE_LOGIN);
            }
        }catch(PDOException $e){
            $msg = isdevmode() ? $e->getMessage() : "";
            flashSet("error","Something Went Wrong. Try Again"." $msg");
            header("Location: ".BASE_URL.ROUTE_LOGIN);
        }
    }
    
?>