<?php
	class Etat extends Model
	{
		
		
	
		function getList($start, $count, $orderby, &$nrel, $where)
		{
			
	
			$db = DBFactory::getInstance();
			
			$sql = '
				SELECT
					etats.id AS id,
					etats.name AS name
			
										
			';
			$from = '
				FROM
					etats
					'.$where.' 
				';
			
			$from .= '
			
				
				ORDER BY etats.id ASC
				
			';
			
			$limit = ' LIMIT '.$start.', '.$count.'';
				
			$db->query($sql.$from);
			
			$nrel = $db->getNumRows();
			$db->query($sql.$from.$limit);
			
			return $db->getArray();
		}
		
	}
?>