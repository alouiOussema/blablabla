<?php
usingClass('Paysys');
class Paypal extends Paysys 
{
	/**
	 * Order BaseObject
	 *
	 * @var Order
	 */
	var $order;
	
	function Paypal(Order $order)
	{
		$this->order = $order;
	}
	
	function submit()
	{
		$order = $this->order;
		$form = '<form method="post" action="https://www.paypal.com/fr/cgi-bin/webscr" id="f">';
		$form .= '<input type="hidden" name="cmd" value="_xclick">';
		$form .= '<input type="hidden" name="business" value="'.PAYPAL_EMAIL.'">';
		$form .= '<input type="hidden" name="item_name" value="'.PAYPAL_ITEM_NAME.'">';
		$form .= '<input type="hidden" name="item_number" value="'.$order->id.'">';
		$form .= '<input type="hidden" name="currency_code" value="'.PAYPAL_CURRENCY_CODE.'">';
		$form .= '<input type="hidden" name="amount" value="'.number_format($order->getTotalPrice(), 2, ",", "").'">';
		$form .= '<input type="hidden" name="return" value="'.C_SERVER_NAME.'retour_paiement.html">';
		$form .= '<input type="hidden" name="no_shipping" value="1">';
		$form .= '<input type="hidden" name="notify_url" value="'.PAYPAL_RETOUR.'">';
		$form .= '<input type="image" src="http://www.paypal.com/fr_FR/i/btn/x-click-but01.gif" name="submit" alt="Effectuez vos paiements via PayPal : une solution rapide, gratuite et sécurisée">';
		return  $form;
	}
	
	function retour()
	{
		$req = 'cmd=_notify-validate';
		
		foreach ($_REQUEST as $key => $value)
		{
		                $value = urlencode(stripslashes($value));
		                $req .= "&$key=$value";
		}
		
		$control = ControlVars::getInstance();
		$payment_status = $control->getRequest('payment_status');
		$payment_amount = $control->getRequest('mc_gross');
		$payment_currency = $control->getRequest('mc_currency');
		$txn_id = $control->getRequest("txn_id");
		
		 // post back to PayPal system to validate
		$header .= "POST /cgi-bin/webscr HTTP/1.0\r\n";
		$header .= "Content-Type: application/x-www-form-urlencoded\r\n";
		$header .= "Content-Length: " . strlen($req) . "\r\n\r\n";
		$fp = fsockopen ('www.sandbox.paypal.com', 80, $errno, $errstr, 30);
		
		while(!$fp && $i<15)
		{
		        $fp = fsockopen ('www.sandbox.paypal.com', 80, $errno, $errstr, 30);
		        $i++;
		}
		 if (!$fp)
		{
		    // HTTP ERROR
		    //couldnt connect at all
		    
		} else
		{
			fputs ($fp, $header . $req);
			while (!feof($fp))
			{
			        $res = fgets ($fp, 1024);
			        if (strcmp ($res, "VERIFIED") == 0)
			        {
				$this->order->status = ORDER_STATUS_PAYED;
				$this->order->transaction_id = $txn_id;
				$this->order->datepayed = date('Y-m-d H:i:s');
				$this->order->save();
			        }
			        else if(strcmp ($res, "INVALID") == 0)
			        {
			        	$this->order->status = ORDER_STATUS_REFUSED;
			        	$this->order->datepayed = date('Y-m-d H:i:s');
			        	$this->order->transaction_id = $txn_id;
			        	$this->order->save();
			        }
			}

		}
	}
}
?>