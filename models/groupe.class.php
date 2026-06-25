<?php
	class Groupe extends Model
	{
		
		
	
		function getList($start, $count, $orderby, &$nrel, $where)
		{
			
	
			$db = DBFactory::getInstance();
			
			$sql = '
				SELECT
					groupes.id AS id,
					groupes.name AS name
			
										
			';
			$from = '
				FROM
					groupes
					'.$where.' 
				';
			
			$from .= '
			
				
				ORDER BY groupes.id ASC
				
			';
			
			$limit = ' LIMIT '.$start.', '.$count.'';
				
			$db->query($sql.$from);
			
			$nrel = $db->getNumRows();
			$db->query($sql.$from.$limit);
			
			return $db->getArray();
		}
		
		function getGroupName($idgroup)
		{
			
	
			$db = DBFactory::getInstance();
			
			$sql = '
				SELECT
					
					groupes.name AS name
			
										
			';
			$from = '
				FROM
					groupes
				WHERE
					groupes.id = '.$idgroup .'
				';
			
			
			
				
			$db->query($sql.$from);
			
			return $db->getArray();
		}
		
		
		function getGroupAbrev($idgroup)
		{
			
	
			$db = DBFactory::getInstance();
			
			$sql = '
				SELECT
					
					groupes.abreviation AS abreviation
			
										
			';
			$from = '
				FROM
					groupes
				WHERE
					groupes.id = '.$idgroup .'
				';
			
			
			
				
			$db->query($sql.$from);
			
			return $db->getScalar();
		}
		
		
		
		
		
		
	}
?>