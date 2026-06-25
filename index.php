<?php 

// ini_set('display_errors', 1);
//     ini_set('display_startup_errors', 1);
//     error_reporting(E_ALL);
define('INFRAMEWORK', 1);
//load the framework
require_once("framework/framework.php");
//the dispatcher is the object that receives the incoming request, processes it by loading the apropiate controller and outputs the result 
$dispatcher = new Dispatcher();
//this is the only point in the framework where output is made
$dispatcher->dispatch();
?>
