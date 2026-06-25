<?php
class Paysys extends BaseObject 
{
	var $clientID;
	var $montant;
	var $boutiqueID;
	var $siteID;
	var $divers;
	var $tpl;
	
	function Paysys($clientID)
	{
		//$this->url = $url;
		$this->clientID = $clientID;
		//$this->boutiqueID = $boutiqueID;
		//$this->montant = $montant;
		//$this->siteID = $siteID;
		$this->tpl = new Smarty();
		$this->tpl->template_dir = C_PATH_TEMPLATES;
		$this->tpl->compile_dir = C_PATH_TEMPLATES_COMPILED;
	}
	
	function retour()
	{
		
	}
	
	function submit()
	{
		
	}
	
	function log()
	{
		$str = "";
		foreach($_REQUEST as $key=>$val)
		{
			$str .= "&" . $key . "=" . $val;
		}

		$fp = fopen("splog.txt", "a");
		fwrite($fp, date("m-d H:i:s") . ":" . $str  . " ip: {$_SERVER['REMOTE_ADDR']}" . "\n");
		fclose($fp);
	}
}
?>