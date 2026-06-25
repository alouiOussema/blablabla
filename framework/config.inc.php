<?php
/**
 * Config
 */
//ini_set('error_reporting', 'E_ALL & ~E_NOTICE');
######### Paths #######################
define('C_ROOT', getcwd().'/');//root of the site (path on disk)
define('C_PATH_FRAMEWORK', C_ROOT.'framework/');//path to the framework
define('C_PATH_LIBS', C_ROOT.'framework/libs73/');
define('PHP4' ,false);
define('C_PATH_TEMPLATES', C_ROOT.'views/');//path to the templates
define('C_PATH_TEMPLATES_COMPILED', C_ROOT.'cache/');//path to the smarty cache directory
define('C_PATH_CONFIG', C_ROOT.'config/');//path to the config directory
define("C_PATH_MODELS", C_ROOT."models/");//path to the model classes directory
define("C_PATH_CONTROLLERS", C_ROOT."controllers/");//path to the controller classes directory

######### Default Values ##################
define('C_DEFAULT_PAGE', 'home');//this is the default controller that will be loaded if nothing comes in the REQUEST param
define('C_DEFAULT_COUNT', 20);//the default number of items to display per page in a listing
define('C_USER_FLAGS' , 'admin|user|notlogged'); //user types (used for defining access types)
define('REQUEST', 'op');//the name of the request variable that will be mapped to the controller 
define('OP', 'action');//the name of the request variable that will be mapped to the controller method
define('C_ADMIN_LOGIN_PAGE', 'adminlogin'); //name of the login controller for the admin part
define('C_LOGIN_PAGE', 'home&action=login'); //name of the login controller for the public part
define ('C_SERVER_NAME', 'https://sales.tanitoss.com');//the server name 
define ('C_URL_MAINPAGE', '');//the main entry point in the app (index.php, or may be left blank if it is also a DirectoryIndex item in apache)
define('C_URL_REWRITE', 0);//turn mod rewrite on or off

#########Database Connection ##############
define('C_DB_SERVER', 'localhost');//db server hostname / ip
define('C_DB_USER', 'ugnkptubtukoz');//db username
//NACEF
define('C_DB_PASS', 'zzfgcexivoug');//db password
define('C_DB_DATABASE', 'tanitoss_salesintranet');//db name
define('C_DB_INTERFACE', 'mysql');

######## Error Handling ################### // [TODO: Reimplement those using the observer pattern]
define('C_DEBUG_MODE', 1);//flag that tells if we are in debug mode
define('C_ERROR_PAGE', 'error');//page user will be redirected to if there was an error in the site
define('C_LOG_NOTICES', 0); //1 = log notice messages, 0 = don't log them (RECOMMANDED VALUE: 0 )
define('C_EXTREME_DEBBUGING' , 0) ; // use only in developement !!!! logs every query
define('C_SHOW_NOTICES', 0); //1= show notices -> not recommanded under production , 0 = don't show notices
//upload paths
define('C_PATH_PHOTOS', C_ROOT.'user_files/');
define('C_PATH_THUMBS', C_PATH_PHOTOS.'thumbs/');
define('C_PATH_THUMBS_MEDIUM', C_PATH_PHOTOS.'thumbs_m/');
define('C_PATH_THUMBS_SMALL', C_PATH_PHOTOS.'thumbs_s/');
define('C_PATH_THUMBS_LIST', C_PATH_PHOTOS.'thumbs_l/');
define('C_PATH_THUMBS_HOME', C_PATH_PHOTOS.'thumbs_h/');
define('C_PATH_THUMBS_ZOOM', C_PATH_PHOTOS.'thumbs_z/');
define('C_URL_PHOTOS', str_replace(C_ROOT, C_SERVER_NAME, C_PATH_PHOTOS));
define('C_URL_THUMBS', str_replace(C_ROOT, C_SERVER_NAME, C_PATH_THUMBS));
define('C_URL_THUMBS_MEDIUM', str_replace(C_ROOT, C_SERVER_NAME, C_PATH_THUMBS_MEDIUM));
define('C_URL_THUMBS_SMALL', str_replace(C_ROOT, C_SERVER_NAME, C_PATH_THUMBS_SMALL));
define('C_URL_THUMBS_ZOOM', str_replace(C_ROOT, C_SERVER_NAME, C_PATH_THUMBS_ZOOM));
define('C_URL_THUMBS_LIST', str_replace(C_ROOT, C_SERVER_NAME, C_PATH_THUMBS_LIST));
define('C_URL_THUMBS_HOME', str_replace(C_ROOT, C_SERVER_NAME, C_PATH_THUMBS_HOME));
define('PAYSYS_CODE', '12345');
define('PAYSYS_SOC', 'Sintax');

//automatic mail params
define('C_MAIL_FROM', 'contact@sintax.com');
define('C_MAIL_REPLY_TO', 'contact@sintax.com');

//payment methods
$payment_methods = array(
	1 => "Carte de credit",
	2 => "Cheque bancaire",
	3 => "Paypal"
);
$sports = array(
        1 => "football",
        2 => "tenis",
        3 => "planche", 
        4 => "VTT",
        5 => "surf"
);
//export
$formats = array(
	1 => 'txt',
	2 => 'csv',
	3 => 'xls',
	4 => 'kelkoo', 
	5 => 'le guide'
);

//Order statuses
define('ORDER_STATUS_CART', 0);
define('ORDER_STATUS_PENDING', 1);
define('ORDER_STATUS_REFUSED', 2);
define('ORDER_STATUS_PAYED', 3);
define('ORDER_STATUS_TREATED', 4);
define('ORDER_STATUS_ARCHIVED', 5);

$statuses = array(
	"0"	=>	"Panier",
	"1"	=>	"En attente de paiement",
	"2"	=>	"Refus&eacute;",
	"3"	=>	"Pay&eacute;",
	"4"	=>	"Trait&eacute;e",
	"5"	=>	"Archiv&eacute;e"
);


//payment system
define('C_PAYSYS_URL', 'paysimulator.html');
define('C_PAYSYS_MERCHANTID', 1);

define('PAYPAL_EMAIL', 'contact@sintax.com');
define('PAYPAL_CURRENCY_CODE', 'EUR');
define('PAYPAL_ITEM_NAME', 'Sintax');
define('PAYPAL_RETOUR', C_SERVER_NAME.'retour_paypal.php');

?>
