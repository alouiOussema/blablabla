<?php
	class Contact extends Model
	{
	  function getcontacts()
		{
				if (!$this->rdv) {
				return false;
			}
			$db = DBFactory::getInstance();
			$sql = '
				SELECT
					contacts.*
			    
				
				FROM
					contacts
					
				Where contacts.rdv='.$this->rdv.'
				ORDER BY id DESC
			
			';
			
			$db->query($sql);
		
			return $db->getArray();
		}
	  function getContactPrincipale($rdv)
		{
				if (!$rdv) {
				return false;
			}
			$db = DBFactory::getInstance();
			$sql = '
				SELECT
					contacts.*
			    
				
				FROM
					contacts
					
				Where contacts.rdv='.$rdv.' AND principale = 1
                                     
				ORDER BY id DESC LIMIT 1
			
			';
		//var_dump($sql);exit;
			$db->query($sql);
		$tab=$db->getArray();
			return $tab[0];
		}
	}
?>