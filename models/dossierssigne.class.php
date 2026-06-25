<?php
	class Dossierssigne extends Model
	{
		function emptyDossiersszignes($id)
		{
			
			$db = DBFactory::getInstance();
			$sql = '
				DELETE FROM dossierssignes WHERE rdv_id='.$id;
			$db->query($sql);
		}
		
		function getList($start, $count, $orderby, &$nrel, $where)
		{
			
			$parts = explode(" ",$orderby);
			switch (trim($parts[0]))
			{
				case "id":
					$o = 'dossierssignes.id';
					break;
				case "name":
					$o = 'dossierssignes.name';
					break;			
					case "statut":
					$o = 'dossierssignes.statut';
					break;			
				default:
					$o = 'dossierssignes.id';
					break;
			}
			$o .= ' '.$parts[1];
			$db = DBFactory::getInstance();
			
			$sql = '
				SELECT
					dossierssignes.id AS id,
					dossierssignes.name AS name,
					dossierssignes.statut AS  statut,
					statut_projets.name AS etat,
             		IF((chef_projets.id),(chef_projets.username),"non affecté a un chef de projet") AS chef
				
										
			';
			$from = '
				FROM
					dossierssignes
					LEFT JOIN projets ON projets.rendezvou=dossierssignes.id
					LEFT JOIN chef_projets ON chef_projets.id=projets.chef
					LEFT JOIN statut_projets ON statut_projets.id=dossierssignes.etat
					'.$where.' 
					
				';
			
			$from .= '
			
				GROUP BY dossierssignes.id
				ORDER BY '.$o.'
				
				
			';
			
			$limit = ' LIMIT '.$start.', '.$count.'';
				
			$db->query($sql.$from);
			
			$nrel = $db->getNumRows();
			$db->query($sql.$from.$limit);
			
			return $db->getArray();
		}
		
				function getListDossier($start, $count, $orderby, &$nrel, $where)
		{
			
			$parts = explode(" ",$orderby);
			switch (trim($parts[0]))
			{
				case "id":
					$o = 'dossierssignes.id';
					break;
				case "name":
					$o = 'dossierssignes.name';
					break;			
					case "statut":
					$o = 'dossierssignes.statut';
					break;			
				default:
					$o = 'dossierssignes.id';
					break;
			}
			$o .= ' '.$parts[1];
			$db = DBFactory::getInstance();
			
			$sql = '
				SELECT
					dossierssignes.id AS id,
					dossierssignes.name AS name,
					dossierssignes.statut AS  statut,
					statut_projets.name AS etat,
             		IF((chef_projets.id),(chef_projets.username),"non affecté a un chef de projet") AS chef
				
										
			';
			$from = '
				FROM
					dossierssignes
					LEFT JOIN projets ON projets.rendezvou=dossierssignes.id
					LEFT JOIN chef_projets ON chef_projets.id=projets.chef
					LEFT JOIN statut_projets ON statut_projets.id=dossierssignes.etat
					'.$where.' 
					
				';
			
			$from .= '
			
				GROUP BY dossierssignes.id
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