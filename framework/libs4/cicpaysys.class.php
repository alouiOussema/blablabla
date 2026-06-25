<?php
usingClass("Paysys");
usingModel('Order');
/******************************************************/
//				class CIC											  
/******************************************************/

class CicPaysys extends Paysys 
{
    
	function CicPaysys($clientID)
	{
	    parent::Paysys($clientID);
	}
	
	function submit()
	{
	  	$this->log();  
		$order = new Order();
		if (!$order->get($this->clientID))
		{
			die;
		}
		
		
	   	$CMCIC_Tpe = $this->getTpe();
	    	$CtlHmac   = CMCIC_CtlHmac($CMCIC_Tpe);      // TPE ok feedback
	    
	    	// Référence: unique, alphaNum (A-Z a-z 0-9), longueur maxi 12 caractères
	    	@$Reference_12 = $order->id;
	    	$Reference_Cde = urlencode(substr($Reference_12, 0, 12));
	    
	    	// Langue: page de paiement "FR","EN","DE","IT","ES" selon options souscrites
	    	#@$Language_2   = $stub_order['language']."FR";   
	    	#$Code_Langue   = urlencode(substr($Language_2 , 0, 2));
	    	$Code_Langue = 'FR';
	    
	    	// Code société: fourni par CM-CIC
	    	$Code_Societe     = $CMCIC_Tpe['soc'];
	    
	    	// Montant: format  "xxxxx.yy" (pas de blancs))
	    	$Montant          = $order->getTotalPrice();
	    
	    		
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
		
		/**
		 * 06-13 08:28:31:
		 * &TPE=0821770
		 * &date=13/06/2007_a_08:59:56
		 * &montant=37.80EUR
		 * &reference=58144&MAC=0FE70D1FBF89604ABFD162884A5C71F656F9F6E9&
		 * texte-libre=-&code-retour=payetest&retourPLUS=--cvxoui--3DveN--3DpaN 
		 * ip: 145.226.1.40

		 */
		
		 $this->log();  
		    // Begin Main : Retrieve Variables posted by CMCIC Payment Server 
		    //              Recevoir les variables postées par le serveur bancaire
		    $CMCIC_reqMethod  = $_SERVER['REQUEST_METHOD'];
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
		    if(strtolower(substr($Verified_Result,0,8)) === 'payetest' || strtolower(substr($Verified_Result === 'paiement',0,8)))
			{
				$order = new Order();
				$order->get($CMCIC_bruteVars['reference']);
				$order->datepayed = date('Y-m-d H:i:s');
				$order->status = ORDER_STATUS_PAYED;
				$order->payment_transaction_id = $txn_id;
				$order->save();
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
		$order = new Order();
		$order->get($this->clientID);
		
	
		$CMCIC_Tpe = array(
		        "tpe" => PAYSYS_CODE,
		        "soc" => PAYSYS_SOC,
		        "key" => PAYSYS_KEY,
		        "retourok" => C_SERVER_NAME.'retour_paiement.html',
		        "retourko" => C_SERVER_NAME.'retour_paiement_annul.html',
		        "submit"   => "Paiement par carte bancaire"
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