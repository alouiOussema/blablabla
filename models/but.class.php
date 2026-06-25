<?php
	class But extends Model
	{
		
		
	
		function getList($start, $count, $orderby, &$nrel, $where)
		{
			
	
			$db = DBFactory::getInstance();
			
			$sql = '
				SELECT
					buts.id AS id,
					buts.name AS name
			
										
			';
			$from = '
				FROM
					buts
					'.$where.' 
				';
			
			$from .= '
			
				
				ORDER BY buts.id ASC
				
			';
			
			$limit = ' LIMIT '.$start.', '.$count.'';
				
			$db->query($sql.$from);
			
			$nrel = $db->getNumRows();
			$db->query($sql.$from.$limit);
			
			return $db->getArray();
		}
		
	}
?>