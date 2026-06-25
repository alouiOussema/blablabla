<?php
	class Designation extends Model
	{
		
		
	
		function getList($start, $count, $orderby, &$nrel, $where)
		{
			
	
			$db = DBFactory::getInstance();
			
			$sql = '
				SELECT
					designations.id AS id,
					designations.name AS name
			
										
			';
			$from = '
				FROM
					designations
					'.$where.' 
				';
			
			$from .= '
			
				
				ORDER BY designations.id ASC
				
			';
			
			$limit = ' LIMIT '.$start.', '.$count.'';
				
			$db->query($sql.$from);
			
			$nrel = $db->getNumRows();
			$db->query($sql.$from.$limit);
			
			return $db->getArray();
		}
		
//		function getGroupName($idgroup)
//		{
//			
//	
//			$db = DBFactory::getInstance();
//			
//			$sql = '
//				SELECT
//					
//					designations.name AS name
//			
//										
//			';
//			$from = '
//				FROM
//					designations
//				WHERE
//					designations.id = '.$idgroup .'
//				';
//			
//			
//			
//				
//			$db->query($sql.$from);
//			
//			return $db->getArray();
//		}
		
		
		
		
		
		
		
		
		
	}
?>