<?php
	class Chef_projet extends Model
	{
	
	
	function getList($start, $count, $orderby, &$nrel, $where)
		{
			
			$parts = explode(" ",$orderby);
			switch (trim($parts[0]))
			{
				case "id":
					$o = 'chef_projets.id';
					break;
				case "name":
					$o = 'chef_projets.nom';
					break;			
				default:
					$o = 'chef_projets.id';
					break;
			}
			$o .= ' '.$parts[1];
			$db = DBFactory::getInstance();
			
			$sql = '
				SELECT
					chef_projets.id AS id,
				
					chef_projets.nom AS nom, 
					chef_projets.prenom AS prenom, 
					chef_projets.adresse AS adresse,
					chef_projets.email AS email,
					chef_projets.username AS username
					
			';
			$from = '
				FROM
					chef_projets
				';
			
			$from .= '
			
				GROUP BY chef_projets.id
				ORDER BY '.$o.'
				
			';
			
			$limit = ' LIMIT '.$start.', '.$count.'';
				
			$db->query($sql.$from);
			
			$nrel = $db->getNumRows();
			$db->query($sql.$from.$limit);
			return $db->getArray();
		}
		
		
		
		
	}
?>