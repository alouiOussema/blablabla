<?php
	class Facture_nextnumber extends Model
	{
		function update_All()
		{
	
	$db = DBFactory::getInstance();
			$sql = '
				update
					facture_nextnumbers
			    
				
				set facture_nextnumbers.is_current=0
			';
			//var_dump($sql);exit;
			$db->query($sql);
	}
	}
	?>