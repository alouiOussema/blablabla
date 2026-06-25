<?php
	class Entreprise extends Model
	{
		
		
	
		function getList($start, $count, $orderby, &$nrel, $where)
		{
			
	
			$db = DBFactory::getInstance();
			
			$sql = '
				SELECT
					entreprises.id AS id,
					entreprises.name AS name
			
										
			';
			$from = '
				FROM
					entreprises
					'.$where.' 
				';
			
			$from .= '
			
				
				ORDER BY entreprises.id ASC
				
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
					
					entreprises.name AS name
			
										
			';
			$from = '
				FROM
					entreprises
				WHERE
					entreprises.id = '.$idgroup .'
				';
			
			
			
				
			$db->query($sql.$from);
			
			return $db->getArray();
		}
		
		
		function getGroupAbrev($idgroup)
		{
			
	
			$db = DBFactory::getInstance();
			
			$sql = '
				SELECT
					
					entreprises.abreviation AS abreviation
			
										
			';
			$from = '
				FROM
					entreprises
				WHERE
					entreprises.id = '.$idgroup .'
				';
			
			
			
				
			$db->query($sql.$from);
			
			return $db->getScalar();
		}
		
		
		
		
		
		
	}
?>