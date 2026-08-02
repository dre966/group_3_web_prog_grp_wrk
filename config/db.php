<?php
$env = parse_ini_file(__DIR__ . "/../.env");

//intentionally set default variables to nothing to force a fix 
$host = isset($env["DATABASE_HOST"]) ? $env["DATABASE_HOST"] : "";
$user = isset($env["DATABASE_USER"]) ? $env["DATABASE_USER"] : "";
$pass = isset($env["DATABASE_PASSWORD"]) ? $env["DATABASE_PASSWORD"] : "";
$database = isset($env["DATABASE"]) ? $env["DATABASE"] : "";
$charset = "utf8mb4";
$devmode = isset($env["DEV_MODE"]) ? $env["DEV_MODE"] : ""; //helps us check if app is in production or development (set manually in /env file)


//This function forces a user to login by returing them to the login page if no user info is found in the session
function isdevmode(){
    global $devmode;
    if(str_contains($devmode, "development")){
        return True;
    }
    else{
        return False;
    }
}
$conn_info = "mysql:host=$host;dbname=$database;charset=$charset"; // this is how PDO know this is a mysql connection

//setting Options for connection
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, //sets pdo to display errore
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, //resturns query result in an associative array form unless otherwise stated
    PDO::ATTR_EMULATE_PREPARES => false //use native prepare statements
];

//try-catch block to cleanly display error
try{
    $pdo = new PDO($conn_info, $user, $pass, $options);
}catch(\PDOException $e){
    // display error depending on app environment...if in development we need to know more about the error 
    // but in prodcution we need to suppress it
    if(str_contains($devmode, "development")){
        echo "Database Error <br> <pre>$e<pre>";
    }
    elseif(str_contains($devmode, "production")){
        echo "Database Failed To Connect";
    }else{
        echo "Failed To Determine Application Environment";
    };


}

?>