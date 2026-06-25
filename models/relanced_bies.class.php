<?php
	class Relanced_bies extends Model
	{
		  function getrelancedby1($id)
		{
				if (!$id) {
				return false;
			}
			$db = DBFactory::getInstance();
			$sql = '
				SELECT
					relanced_bies.id as id,
					relanced_bies.rdv as rdv,
					relanced_bies.relanced_by1 as relanced_by1,
					admins.prenom as username
					
					
			    
				
				FROM
					relanced_bies left join admins on admins.id=relanced_bies.relanced_by1 			
				Where relanced_bies.rdv='.$id.'
			
			';
			
			$db->query($sql);
		
			return $db->getArray();
		}
		  function getrelancedby2($id)
		{
				if (!$id) {
				return false;
			}
			$db = DBFactory::getInstance();
			$sql = '
				SELECT
					relanced_bies.id as id,
					relanced_bies.rdv as rdv,
					relanced_bies.relanced_by2 as relanced_by2
					
					
			    
				
				FROM
					relanced_bies 			
				Where relanced_bies.rdv='.$id.'
			
			';
			
			$db->query($sql);
		
			return $db->getArray();
		}
		  function getrelancedby3($id)
		{
				if (!$id) {
				return false;
			}
			$db = DBFactory::getInstance();
			$sql = '
				SELECT
					relanced_bies.id as id,
					relanced_bies.rdv as rdv,
					relanced_bies.relanced_by3 as relanced_by3
					
					
			    
				
				FROM
					relanced_bies 			
				Where relanced_bies.rdv='.$id.'
			
			';
			
			$db->query($sql);
		
			return $db->getArray();
		}
	}
	
	?>