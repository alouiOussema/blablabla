<?php
/**
 * miniframework
 */
 ini_set("display_errors",0);
session_start();
/*
ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
	*/
//ob_start();
// NACEF
//if (!$surpress_headers)
header("Content-Type: text/html; charset=UTF-8");
//header("Content-Type: text/html; charset=iso-8859-1");

//if (!PHP4)
	//date_default_timezone_set("Europe/Bucharest");
if (preg_match('/.*WIN.*/', PHP_OS)) {
	define('C_TMP_DIR', getcwd().'/cache/')	;
} else {
	define('C_TMP_DIR', '/tmp/');
}

require_once("framework/config/config.inc.php");

require_once("framework/config/modules.inc.php");

require_once("framework/functions.inc.php");

	
usingClass("BaseObject");
require_once('framework/thirdparty/smarty3/libs/Smarty.class.php');

require_once('framework/cmcic_hmac.php');

require_once(C_PATH_LIBS.'db.interface.php');
//set_error_handler("FrameworkErrorHandler");
 //echo phpinfo();
usingClass("BaseController");
usingClass("Registry");
usingClass('View');
usingClass("ControlVars");
usingClass("Dispatcher");
usingClass("Model");
usingClass('DBFactory');
usingClass("DbMysql");


	$registry = Registry::getInstance();
	$control = ControlVars::getInstance();
$registry->put("modules", $modules);
$registry->put("payment_methods", $payment_methods);
$registry->put("sports", $sports);
$registry->put("formats", $formats);
$registry->put("statuses", $statuses);

?>
