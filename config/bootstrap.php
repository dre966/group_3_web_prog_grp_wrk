<?php
define("ROOT_PATH", dirname(__DIR__));
define('INCLUDES_PATH', ROOT_PATH .'/includes');
define('CONFIG_PATH', ROOT_PATH .'/config');

define('BASE_URL', "http://localhost/hostel-management-system");
define('CONTROLLERS_URL', BASE_URL . '/controllers');

require_once INCLUDES_PATH . '/routes.php';
require_once INCLUDES_PATH . '/auth_check.php';
require_once  CONFIG_PATH. '/db.php';

?>