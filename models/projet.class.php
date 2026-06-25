<?php
	class Projet extends Model
	{
	
	
	function getListChef($start, $count, $orderby, &$nrel, $where)
		{
			$parts = explode(" ",$orderby);
			switch (trim($parts[0]))
			{
				case "id":
					$o = 'projets.id';
					break;
				
				default:
					$o = 'projets.id';
					break;
			}
			$o .= ' '.$parts[1];
			$db = DBFactory::getInstance();
			
			$sql = '
				SELECT
					projets.id AS id,
					projets.chef AS chef,
					projets.statut AS statut,
					projets.commentaire AS commentaire,
					DATE_FORMAT(projets.date_affectation, "%d.%m.%Y") AS date_affectation,
					DATE_FORMAT(projets.date_modification, "%d.%m.%Y") AS date_modification,
					DATE_FORMAT(projets.date_debut, "%d.%m.%Y") AS date_debut,
					DATE_FORMAT(projets.date_fin, "%d.%m.%Y") AS date_fin,
					dossierssignes.name AS identite
					
			';
			$from = '
				FROM
					projets
				
				LEFT JOIN dossierssignes ON dossierssignes.id=projets.rendezvou
			
				'.$where.'
				
			';
			
			$from .= '
				GROUP BY projets.id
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