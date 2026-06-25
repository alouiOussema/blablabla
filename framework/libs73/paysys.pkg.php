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
		$this->tpl->template_dir = C_DIR_BLOCK_TEMPLATES;
		$this->tpl->compile_dir = C_DIR_BLOCK_TEMPLATES_C;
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
/******************************************************/
//				class CecPaysys											  
/******************************************************/

class CecPaysys extends Paysys 
{
	
	function submit()
	{
		$this->tpl->assign("URL", SiteController::getPageUrl("shop", "action=ps_ok"));
		$this->tpl->display("cec.html");
	}
}

/******************************************************/
//				class DemoPaysys											  
/******************************************************/

class DemoPaysys extends Paysys 
{
	function DemoPaysys($clientID)
	{
		parent::Paysys($clientID);
		
		$tdo_order = new TDO_Order();
		$tdo_order->get($this->clientID);
		$this->boutiqueID = $tdo_order->site_id;
		
		$this->montant = $tdo_order->getTotalPrice();
	}
	
	function submit()
	{
		$tdo_order->getTotalPrice();
		$url = SiteController::getPageUrl("shop", "action=cc_demo");
		$this->tpl->assign("URL", $url);
		$this->tpl->assign("CLIENTID", $this->clientID);
		$this->tpl->assign("BOUTIQUEID", $this->boutiqueID);
		$this->tpl->assign("MONTANT", $this->montant);
		
		$this->tpl->display("cc_demo.html");
		exit();
	}
	
	function retour()
	{
		$ordrID = $_REQUEST['id_client'];
		$tdo_order = new TDO_Order();
		$tdo_status = new TDO_Orderstatus();
		
		$tdo_order->get($ordrID);
		$tdo_status->getConfirmCode();
		if($_REQUEST['etat'] == 1)
		{
			$tdo_order->ps_ok_date = date("Y-m-d H:i:s");
			$tdo_order->status = $tdo_status->id;
			$tdo_order->save();
		}
		
		$this->log();
	}
}

class PaypalPaysys extends Paysys 
{
	function PaypalPaysys($clientID)
	{
		parent::Paysys($clientID);
	}
	
	function submit()
	{
		$tdo_order = new TDO_Order();
		$tdo_order->get($this->clientID);
		
		$tdo_country =  new TDO_Country();
		$tdo_country->get($tdo_order->country_id);
		
		$tdo_paysys = new TDO_Paymethods();
		$tdo_paysys->get($tdo_order->pay_method);
		
		$tpl = new Smarty();
		$tpl->template_dir = C_DIR_BLOCK_TEMPLATES;
		$tpl->compile_dir = C_DIR_BLOCK_TEMPLATES_C;
		
		$tdo_order->getItems();
		$tpl->assign("PAYPAL", array(
							"business" => $tdo_paysys->merchant,
							"order_id" => $tdo_order->id,
							"merchant" => $tdo_paysys->merchant,
							"identity_token" => $tdo_paysys->identity_token,
							"notify_url" => C_PAYPAL_RETURN_URL,
							
							"items" => $tdo_order->getItemsArr(),
							"country" => $tdo_country->code2,
							"shipping" => $tdo_order->delivery_price,
							"return" => SiteController::getPageUrl("shop", "action=ps_ok"),
							"cancel_return" => SiteController::getPageUrl("shop", "action=ps_nok"),
							
							"totalprice" => $tdo_order->getTotalPrice()
						)
					);
					
		$tpl->display("cc_paypal.html");
		exit();
	}
	
	function retour()
	{
		$req = 'cmd=_notify-validate';

		foreach ($_REQUEST as $key => $value)
		{
				$value = urlencode(stripslashes($value));
				$req .= "&$key=$value";
		}	
		
		// post back to PayPal system to validate
		$header .= "POST /cgi-bin/webscr HTTP/1.0\r\n";
		$header .= "Content-Type: application/x-www-form-urlencoded\r\n";
		$header .= "Content-Length: " . strlen($req) . "\r\n\r\n";
		$fp = fsockopen ('www.sandbox.paypal.com', 80, $errno, $errstr, 30);
		
		// assign posted variables to local variables
		$item_name = $_REQUEST['item_name'];
		$ordrID = $_REQUEST['item_number'];
		$payment_status = $_REQUEST['payment_status'];
		$payment_amount = $_REQUEST['mc_gross'];
		$payment_currency = $_REQUEST['mc_currency'];
		$txn_id = $_REQUEST['txn_id'];
		$receiver_email = $_REQUEST['receiver_email'];
		$payer_email = $_REQUEST['payer_email'];
		
		$i=0;
		
		//try to re-connect if case
		while(!$fp && $i<15)
		{
			$fp = fsockopen ('www.sandbox.paypal.com', 80, $errno, $errstr, 30);
			$i++;
		} 

		if (!$fp)
		{
			// HTTP ERROR
			//couldnt connect at all
			logMsg("errrorr connecting");
		} else
		{
			fputs ($fp, $header . $req);
			while (!feof($fp))
			{
				$res = fgets ($fp, 1024);
				if (strcmp ($res, "VERIFIED") == 0)
				{
					logMsg("passed");
					//resolve order
					$tdo_order = new TDO_Order();
					$tdo_status = new TDO_Orderstatus();
				
					$tdo_order->get($ordrID);
					$tdo_status->getConfirmCode();
					$tdo_order->save();	
					$tdo_order->ps_ok_date = date("Y-m-d H:i:s");
					$tdo_order->status = $tdo_status->id;
					$tdo_order->ps_trans_id = $txn_id;
					
					$this->log();
					if(!$tdo_order->findPsTransId($txn_id)) $tdo_order->save();
					else logMsg("invalid code: $txn_id  - $ordrID");
				}
				else if(strcmp ($res, "INVALID") == 0)
				{
					// log for manual investigation
					$tdo_order = new TDO_Order();
					$tdo_status = new TDO_Orderstatus();
				
					$tdo_order->get($ordrID);
					$tdo_status->site_id = $tdo_order->site_id;
					$tdo_order->save();	
					$tdo_order->ps_ok_date = date("Y-m-d H:i:s");
					$tdo_order->status = $tdo_status->id;
					$tdo_order->ps_trans_id = $txn_id;
					
					$this->log();
					if(!$tdo_order->findPsTransId($txn_id)) $tdo_order->save();
					else logMsg("invalid code: $txn_id  - $ordrID");
					logMsg("invalid");
				}
			}
			
			fclose ($fp);
		}
	}	
}


/******************************************************/
//				class cyberplus											  
/******************************************************/

class CyberplusPaysys extends Paysys 
{
	function CyberplusPaysys($clientID)
	{
		parent::Paysys($clientID);
	}
	
	function submit()
	{

		$tdo_order = new TDO_Order();
		$tdo_order->get($this->clientID);
		
		$tdo_country =  new TDO_Country();
		$tdo_country->get($tdo_order->country_id);
		
		$tdo_paysys = new TDO_Paymethods();
		$tdo_paysys->get($tdo_order->pay_method);
		
		$tpl = new Smarty();
		$tpl->template_dir = C_DIR_BLOCK_TEMPLATES;
		$tpl->compile_dir = C_DIR_BLOCK_TEMPLATES_C;
			
		//print ("<HTML><HEAD><TITLE>CYBERPLUS - Paiement Securise sur Internet</TITLE></HEAD>");
		//print ("<BODY bgcolor=#ffffff>");
		//print ("<Font color=#000000>");
		//print ("<center><H1>Test de l'API plug-in CYBERPLUS</H1></center><br><br>");
		
		
			//		Affectation des paramètres obligatoires
		
			$parm="merchant_id={$tdo_paysys->merchant}";
			$parm="$parm merchant_country=fr";
			$parm="$parm amount=" . str_replace(".", "", sprintf("%.2f", $tdo_order->getTotalPrice()));
			$parm="$parm currency_code=978";
		
		
			// Initialisation du chemin du fichier pathfile (à modifier)
			    //   ex :
			   	//    -> Windows : $parm="$parm pathfile=c:\\repertoire\\pathfile";
			    //    -> Unix    : $parm="$parm pathfile=/home/repertoire/pathfile";
			    
			$parm="$parm pathfile=/var/www/html/creation-sites-paris.com/app/cyberplus/param/pathfile";
		
			//		Si aucun transaction_id n'est affecté, request en génère
			//		un automatiquement à partir de heure/minutes/secondes
			//		Référez vous au Guide du Programmeur pour
			//		les réserves émises sur cette fonctionnalité
			//
					$parm="$parm transaction_id={$this->clientID}";
		
		
		
			//		Affectation dynamique des autres paramètres
			// 		Les valeurs proposées ne sont que des exemples
			// 		Les champs et leur utilisation sont expliqués dans le Dictionnaire des données
			//
			 		$parm="$parm normal_return_url=" . SiteController::getPageUrl("shop", "action=ps_ok");
					$parm="$parm cancel_return_url=" . SiteController::getPageUrl("shop", "action=ps_nok");
					$parm="$parm automatic_response_url=" . C_CYBERPLUS_RETURN_URL;
					$parm="$parm language=fr";
					$parm="$parm payment_means=CB,2,VISA,2,MASTERCARD,2";
			//		$parm="$parm header_flag=no";
			//		$parm="$parm capture_day=";
			//		$parm="$parm capture_mode=";
			//		$parm="$parm bgcolor=";
			//		$parm="$parm block_align=";
			//		$parm="$parm block_order=";
			//		$parm="$parm textcolor=";
			//		$parm="$parm receipt_complement=";
			//		$parm="$parm caddie=mon_caddie";
			//		$parm="$parm customer_id=";
					$parm="$parm customer_email={$tdo_order->email}";
			//		$parm="$parm customer_ip_address=";
			//		$parm="$parm data=";
			//		$parm="$parm return_context=";
			//		$parm="$parm target=";
			//		$parm="$parm order_id=";
		
		
			//		Les valeurs suivantes ne sont utilisables qu'en pré-production
			//		Elles nécessitent l'installation de vos fichiers sur le serveur de paiement
			//
			// 		$parm="$parm normal_return_logo=";
			// 		$parm="$parm cancel_return_logo=";
			// 		$parm="$parm submit_logo=";
			// 		$parm="$parm logo_id=";
			// 		$parm="$parm logo_id2=";
			// 		$parm="$parm advert=";
			// 		$parm="$parm background_id=";
			// 		$parm="$parm templatefile=";
		
		
			//		insertion de la commande en base de données (optionnel)
			//		A développer en fonction de votre système d'information
		
			// Initialisation du chemin de l'executable request (à modifier)
			// ex :
			$path_bin = "/var/www/html/creation-sites-paris.com/app/cyberplus/bin/request";
			// -> Unix    : $path_bin = "/home/repertoire/bin/request";
			//
		
			//$path_bin = "chemin_du_fichier_request";
		
		
			//	Appel du binaire request
		
			logMsg($parm);
			$result=exec("$path_bin $parm");
		
			//	sortie de la fonction : $result=!code!error!buffer!
			//	    - code=0	: la fonction génère une page html contenue dans la variable buffer
			//	    - code=-1 	: La fonction retourne un message d'erreur dans la variable error
		
			//On separe les differents champs et on les met dans une variable tableau
		
			$tableau = explode ("!", "$result");
		
			//	récupération des paramètres
		
			$code = $tableau[1];
			$error = $tableau[2];
			$message = $tableau[3];
		
			//  analyse du code retour
		
/*		  if (( $code == "" ) && ( $error == "" ) )
		 	{
		  	print ("<BR><CENTER>erreur appel request</CENTER><BR>");
		  	print ("executable request non trouve $path_bin");
		 	}
		
			//	Erreur, affiche le message d'erreur
		
			else if ($code != 0){
				print ("<center><b><h2>Erreur appel API de paiement.</h2></center></b>");
				print ("<br><br><br>");
				print (" message erreur : $error <br>");
			}
		
			//	OK, affiche le formulaire HTML
			else {
				print ("<br><br>");
				
				# OK, affichage du mode DEBUG si activé
				print (" $error <br>");
				
				print ("  $message <br>");
			}
*/		
		
		if($code == 0)
		{
			$tpl->assign("MESSAGE", $message);
			$tpl->display("cc_cyberplus.html");
		}
		
		exit;
	}
	
	function retour($tableau)
	{
		
	
		//	Sortie de la fonction : !code!error!v1!v2!v3!...!v29
		//		- code=0	: la fonction retourne les données de la transaction dans les variables v1, v2, ...
		//				: Ces variables sont décrites dans le GUIDE DU PROGRAMMEUR
		//		- code=-1 	: La fonction retourne un message d'erreur dans la variable error
	
	
		//	on separe les differents champs et on les met dans une variable tableau
	
		$code = $tableau[1];
		$error = $tableau[2];
		$merchant_id = $tableau[3];
		$merchant_country = $tableau[4];
		$amount = $tableau[5];
		$transaction_id = $tableau[6];
		$payment_means = $tableau[7];
		$transmission_date= $tableau[8];
		$payment_time = $tableau[9];
		$payment_date = $tableau[10];
		$response_code = $tableau[11];
		$payment_certificate = $tableau[12];
		$authorisation_id = $tableau[13];
		$currency_code = $tableau[14];
		$card_number = $tableau[15];
		$cvv_flag = $tableau[16];
		$cvv_response_code = $tableau[17];
		$bank_response_code = $tableau[18];
		$complementary_code = $tableau[19];
		$complementary_info= $tableau[20];
		$return_context = $tableau[21];
		$caddie = $tableau[22];
		$receipt_complement = $tableau[23];
		$merchant_language = $tableau[24];
		$language = $tableau[25];
		$customer_id = $tableau[26];
		$order_id = $tableau[27];
		$customer_email = $tableau[28];
		$customer_ip_address = $tableau[29];
		$capture_day = $tableau[30];
		$capture_mode = $tableau[31];
		$data = $tableau[32];
	
	
		// Initialisation du chemin du fichier de log (à modifier)
	    //   ex :
	    //    -> Windows : $logfile="c:\\repertoire\\log\\logfile.txt";
	    //    -> Unix    : $logfile="/home/repertoire/log/logfile.txt";
	    //
	
		$logfile="cyberplus.log";
	
		// Ouverture du fichier de log en append
	
		$fp=fopen($logfile, "a");
	
		//  analyse du code retour
	
	  if (( $code == "" ) && ( $error == "" ) )
	 	{
	  	fwrite($fp, "erreur appel response\n");
	  	print ("executable response non trouve $path_bin\n");
	 	}
	
		//	Erreur, sauvegarde le message d'erreur
	
		else if ( $code != 0 ){
	        fwrite($fp, " API call error.\n");
	        fwrite($fp, "Error message :  $error\n");
	 	}
		else {
	
		// OK, Sauvegarde des champs de la réponse
	
		//00- transaction 0k
		if($response_code == '00' && $bank_response_code == '00')
		{
			$tdo_order = new TDO_Order();
			$tdo_status = new TDO_Orderstatus();
			
			$tdo_order->get($transaction_id);
			
			$tdo_status->getConfirmCode();
			$tdo_order->save();	
			$tdo_order->ps_ok_date = date("Y-m-d H:i:s");
			$tdo_order->status = $tdo_status->id;
			$tdo_order->ps_trans_id = $txn_id;
					
			$tdo_order->save();
			$this->log();
		}
		/*fwrite( $fp, "merchant_id : $merchant_id\n");
		fwrite( $fp, "merchant_country : $merchant_country\n");
		fwrite( $fp, "amount : $amount\n");
		fwrite( $fp, "transaction_id : $transaction_id\n");
		fwrite( $fp, "transmission_date: $transmission_date\n");
		fwrite( $fp, "payment_means: $payment_means\n");
		fwrite( $fp, "payment_time : $payment_time\n");
		fwrite( $fp, "payment_date : $payment_date\n");
		fwrite( $fp, "response_code : $response_code\n");
		fwrite( $fp, "payment_certificate : $payment_certificate\n");
		fwrite( $fp, "authorisation_id : $authorisation_id\n");
		fwrite( $fp, "currency_code : $currency_code\n");
		fwrite( $fp, "card_number : $card_number\n");
		fwrite( $fp, "cvv_flag: $cvv_flag\n");
		fwrite( $fp, "cvv_response_code: $cvv_response_code\n");
		fwrite( $fp, "bank_response_code: $bank_response_code\n");
		fwrite( $fp, "complementary_code: $complementary_code\n");
		fwrite( $fp, "complementary_info: $complementary_info\n");
		fwrite( $fp, "return_context: $return_context\n");
		fwrite( $fp, "caddie : $caddie\n");
		fwrite( $fp, "receipt_complement: $receipt_complement\n");
		fwrite( $fp, "merchant_language: $merchant_language\n");
		fwrite( $fp, "language: $language\n");
		fwrite( $fp, "customer_id: $customer_id\n");
		fwrite( $fp, "order_id: $order_id\n");
		fwrite( $fp, "customer_email: $customer_email\n");
		fwrite( $fp, "customer_ip_address: $customer_ip_address\n");
		fwrite( $fp, "capture_day: $capture_day\n");
		fwrite( $fp, "capture_mode: $capture_mode\n");
		fwrite( $fp, "data: $data\n");
		fwrite( $fp, "-------------------------------------------\n");*/
		}
	
		fclose ($fp);

	}
}

/******************************************************/
//				class CIC											  
/******************************************************/

class CicPaysys extends Paysys 
{
    
    function CicPaysys($clientID)
    {
        parent::Paysys($clientID);
        require_once 'CMCIC_HMAC.inc.php';
    }
	
	function submit()
	{
        $tdo_order = new TDO_Order();
		$tdo_order->get($this->clientID);
		
        $CMCIC_Tpe = $this->getTpe();
        $CtlHmac   = CMCIC_CtlHmac($CMCIC_Tpe);      // TPE ok feedback
        
        // Référence: unique, alphaNum (A-Z a-z 0-9), longueur maxi 12 caractères
        @$Reference_12 = $tdo_order->id;
        $Reference_Cde = urlencode(substr($Reference_12, 0, 12));
        
        // Langue: page de paiement "FR","EN","DE","IT","ES" selon options souscrites
        #@$Language_2   = $stub_order['language']."FR";   
        #$Code_Langue   = urlencode(substr($Language_2 , 0, 2));
        $Code_Langue = 'FR';
        
        // Code société: fourni par CM-CIC
        $Code_Societe     = $CMCIC_Tpe['soc'];
        
        // Montant: format  "xxxxx.yy" (pas de blancs))
        $Montant          = $tdo_order->getTotalPrice();
        
        // Devise: norme ISO 4217 
        $Devise           = "EUR";
        
        // texte libre: une référence longue, des contextes de session pour le retour .
        $Texte_Libre      = "";
        
        // Texte du bouton pour accéder au serveur CM-CIC
        $Texte_Bouton     = $CMCIC_Tpe['submit']; 
        
        // ----------------------------------------------------------------------------
        // Calling payment form function
        //                           ********************
        // Appel de la fonction formulaire de paiement
        // ----------------------------------------------------------------------------
        $Formulaire_Paiement = $this->CreerFormulaireHmac($CMCIC_Tpe,
                                                     $Montant,
                                                     $Devise,
                                                     $Reference_Cde,
                                                     $Texte_Libre,
                                                     $Code_Langue,
                                                     $Code_Societe,
                                                     $Texte_Bouton);

        $this->tpl->assign('form', $Formulaire_Paiement);
        $this->tpl->display('cc_cic.tpl');
        exit;
    }
    
    function retour()
	{
        // Begin Main : Retrieve Variables posted by CMCIC Payment Server 
        //              Recevoir les variables postées par le serveur bancaire
        
        $CMCIC_reqMethod  = $HTTP_SERVER_VARS["REQUEST_METHOD"];
        if (($CMCIC_reqMethod == "GET") or ($CMCIC_reqMethod == "POST")) {
            $wCMCIC_bruteVars = "HTTP_".$CMCIC_reqMethod."_VARS";
            $CMCIC_bruteVars  = ${$wCMCIC_bruteVars};
        }
        else
            die ('Invalid REQUEST_METHOD (not GET, not POST).');

        // TPE init variables
        // variables initiales TPE
        @$CMCIC_Tpe = $this->getTpe();
        
        // Message Authentication
        // Test d'authentification
        @$CMCIC_authVars   = $this->TesterHmac($CMCIC_Tpe, $CMCIC_bruteVars );
        
        @$Verified_Result  = $CMCIC_authVars['resultatVerifie'];
        
        
        // <<<--- code <<<--- 
        // (Cas / Case : "None" , "Annulation" , "Payetest", "Paiement")
        //-----------------------------------------------------------------------------
        // Dump variables may give you an idea about what to do
        //                           ********************
        // Vider ces variables peut vous aider à voir ce qui est à coder
        //-----------------------------------------------------------------------------
        // var_dump($Verified_Result_Array);
        // var_dump($CMCIC_bruteVars);
        // var_dump($CMCIC_authVars);
        if($Verified_Result === 'Payetest' || $Verified_Result === 'Paiement')
		{
			$tdo_order = new TDO_Order();
			$tdo_status = new TDO_Orderstatus();
			
			$tdo_order->get($CMCIC_bruteVars['reference']);
			
			$tdo_status->getConfirmCode();
			$tdo_order->save();	
			$tdo_order->ps_ok_date = date("Y-m-d H:i:s");
			$tdo_order->status = $tdo_status->id;
			$tdo_order->ps_trans_id = $txn_id;
					
			$tdo_order->save();
            $this->log();
		}

        //-----------------------------------------------------------------------------
        // Send receipt to CMCIC server
        // Envoyer un A/R au serveur bancaire
        //-----------------------------------------------------------------------------
        @printf (CMCIC_PHP2_RECEIPT, $CMCIC_authVars['accuseReception']);
        exit;
	}
    
    function getTpe()
    {
        $tdo_order = new TDO_Order();
		$tdo_order->get($this->clientID);
        $tdo_paysys = new TDO_Paymethods();
		$tdo_paysys->get($tdo_order->pay_method);

        $CMCIC_Tpe = array(
            "tpe" => $tdo_paysys->code,
            "soc" => $tdo_paysys->merchant,
            "key" => 'ebd87ce64f00eb9edd7bf0e6d8b19951118d4e01',
            "retourok" => SiteController::getPageUrl('shop', 'action=ps_ok'),
            "retourko" => SiteController::getPageUrl('shop', 'action=ps_nok'),
            "submit"   => "Card Payment - Paiement CB"
        );
        return $CMCIC_Tpe;
    }

    // ----------------------------------------------------------------------------
    // function HtmlEncode
    //
    // IN:  chaine a encoder / String to encode
    // OUT: Chaine encodée / Encoded string
    //
    // Description: Encode special characters under HTML format
    //                           ********************
    //              Encodage des caractères speciaux au format HTML
    // ----------------------------------------------------------------------------
    function HtmlEncode ($data)
    {
        $SAFE_OUT_CHARS = "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz1234567890._-";
        $encoded_data = "";
        $result = "";
        for ($i=0; $i<strlen($data); $i++)
        {
            if (strchr($SAFE_OUT_CHARS, $data{$i})) {
                $result .= $data{$i};
            }
            else if (($var = bin2hex(substr($data,$i,1))) <= "7F"){
                $result .= "&#x" . $var . ";";
            }
            else
                $result .= $data{$i};
                
        }
        return $result;
    }
    
    // ----------------------------------------------------------------------------
    // function CreerFormulaireHmac
    //
    // IN: Numéro de TPE / TPE number
    //     Référence commande/ Order reference
    //     Code langue / Language code
    //     Code société / Company code
    //     Montant / Amount
    //     Devise / Currency
    //     Texte libre / Order Comment
    //     Texte du bouton / Button Text
    // OUT: Formulaire de paiement / Payment form
    //
    // Description: Génération du formulaire / Format CMCIC Payment Form
    // ----------------------------------------------------------------------------
    function CreerFormulaireHmac($CMCIC_Tpe,
                                   $Amount,
                                   $Currency,
                                   $Order_Reference,
                                   $Order_Comment,
                                   $Language_Code,
                                   $Merchant_Code,
                                   $Button_Text)
    {
        // Prepare the return link. Context will be added to return Url
        // Préparation du lien de retour. Un contexte est ajouté au lien.
        $Return_Context = "?order_ref=".$Order_Reference;
    
        if ($Order_Comment == "") { $Order_Comment .= "-"; }
    
        $Order_Date = date("d/m/Y:H:i:s");
        $Language_2 = substr($Language_Code, 0, 2);
    
        $PHP1_FIELDS = sprintf(CMCIC_PHP1_FIELDS, "",
                                                  $CMCIC_Tpe["tpe"],
                                                  $Order_Date,
                                                  $Amount,
                                                  $Currency,
                                                  $Order_Reference,
                                                  $Order_Comment,
                                                  CMCIC_VERSION,
                                                  $Language_2,
                                                  $Merchant_Code);
    
        $keyedMAC = CMCIC_hmac($CMCIC_Tpe, $PHP1_FIELDS);
    
        return sprintf(CMCIC_PHP1_FORM, $this->HtmlEncode( CMCIC_SERVER ),
                                        $this->HtmlEncode( CMCIC_DIR ),
                                        $this->HtmlEncode( CMCIC_VERSION ), 
                                        $this->HtmlEncode( $CMCIC_Tpe["tpe"] ),
                                        $this->HtmlEncode( $Order_Date ),
                                        $this->HtmlEncode( $Amount ),
                                        $this->HtmlEncode( $Currency ),
                                        $this->HtmlEncode( $Order_Reference ),
                                        $this->HtmlEncode( $keyedMAC ),
                                        $this->HtmlEncode( $CMCIC_Tpe["retourko"] ),
                                        $this->HtmlEncode( $Return_Context ),
                                        $this->HtmlEncode( $CMCIC_Tpe["retourok"] ),
                                        $this->HtmlEncode( $Return_Context ),
                                        $this->HtmlEncode( $CMCIC_Tpe["retourko"] ),
                                        $this->HtmlEncode( $Return_Context ),
                                        $this->HtmlEncode( $Language_2 ),
                                        $this->HtmlEncode( $Merchant_Code ),
                                        $this->HtmlEncode($Order_Comment),
                                        $this->HtmlEncode( $Button_Text ));
    }
    
    // ----------------------------------------------------------------------------
    // function TesterHmac
    //
    // IN: Paramètres du Tpe / Tpe parameters
    //     Champs du formulaire / Form fields
    // OUT: Résultat vérification / Verification result
    // description: Vérifier le MAC et préparer la Reponse
    //              Perform MAC verification and create Receipt
    // ----------------------------------------------------------------------------
    function TesterHmac($CMCIC_Tpe, $CMCIC_bruteVars )
    {
       @$php2_fields = sprintf(CMCIC_PHP2_FIELDS, $CMCIC_bruteVars['retourPLUS'], 
                                                  $CMCIC_Tpe["tpe"], 
                                                  $CMCIC_bruteVars["date"],
                                                  $CMCIC_bruteVars['montant'],
                                                  $CMCIC_bruteVars['reference'],
                                                  $CMCIC_bruteVars['texte-libre'],
                                                   CMCIC_VERSION,
                                                  $CMCIC_bruteVars['code-retour']);
    
    
        if ( strtolower($CMCIC_bruteVars['MAC'] ) == CMCIC_hmac($CMCIC_Tpe, $php2_fields) ):
            $result  = $CMCIC_bruteVars['code-retour'].$CMCIC_bruteVars['retourPLUS'];
            $receipt = CMCIC_PHP2_MACOK;
        else: 
            $result  = 'None';
            $receipt = CMCIC_PHP2_MACNOTOK.$php2_fields;
        endif;
    
        $mnt_lth = strlen($CMCIC_bruteVars['montant'] ) - 3;
        if ($mnt_lth > 0):
            $currency = substr($CMCIC_bruteVars['montant'], $mnt_lth, 3 );
            $amount   = substr($CMCIC_bruteVars['montant'], 0, $mnt_lth );
        else:
            $currency = "";
            $amount   = $CMCIC_bruteVars['montant'];
        endif;
    
        return array( "resultatVerifie" => $result ,
                      "accuseReception" => $receipt ,
                      "tpe"             => $CMCIC_bruteVars['TPE'],
                      "reference"       => $CMCIC_bruteVars['reference'],
                      "texteLibre"      => $CMCIC_bruteVars['texte-libre'],
                      "devise"          => $currency,
                      "montant"         => $amount);
    }
    
}

?>