<?php

	class Historique extends Model

	{

		function getList()
		{
			
			$db = DBFactory::getInstance();
						$sql = '
				SELECT
					historiques.id AS id,
					historiques.action as action,
					historiques.admin as admin,
					historiques.rdv as rdv,
					historiques.dateedit as dateedit,
					admins.prenom as username
				
				FROM
					historiques
					left join admins on admins.id=historiques.admin

				'
				;
		
			
			$db->query($sql);
			return $db->getArray();
		}
		
		function delete()
		{
			if (!$this->id)
			{
				return false;
			}
			$db = DBFactory::getInstance();
			$sql = '
				DELETE FROM historiques WHERE id='.$this->id;
			$db->query($sql);
		}

		
function editedrdvToday($date,$where)
		{
			
			$db = DBFactory::getInstance();
					
				$sql = '
				SELECT DISTINCT
					historiques.id AS id,
					historiques.admin AS admin,
					historiques.rdv AS rdv,
					historiques.action AS action,
					historiques.action_text AS action_text,
					historiques.dateedit AS dateedit

				FROM
					historiques
				
					
				WHERE
					historiques.dateedit ="' . $date .'"  '.$where.'
					
					group by historiques.rdv ORDER BY historiques.dateedit ASC'
					;

		
			
			$db->query($sql);
			return $db->getArray();
		}
		
		function editedrdvXday($date,$dateX,$where)
		{
			
			$db = DBFactory::getInstance();
					
				$sql = '
				SELECT DISTINCT
					historiques.id AS id,
					historiques.admin AS admin,
					historiques.rdv AS rdv,
					historiques.action AS action,
					historiques.action_text AS action_text,
					historiques.dateedit AS dateedit

				FROM
					historiques
				
					
				WHERE
					(historiques.dateedit BETWEEN "' . $date .'" and "'.$dateX.'")  '.$where.'
					
				group by historiques.rdv	ORDER BY historiques.dateedit ASC'
					;

		
			
			$db->query($sql);
			return $db->getArray();
		}
		
		
		
		
		
		
		function commentedrdvToday($date,$where)
		{
			
			$db = DBFactory::getInstance();
					
				$sql = '
				SELECT DISTINCT
					historiques.id AS id,
					historiques.admin AS admin,
					historiques.rdv AS rdv,
					historiques.action AS action,
					historiques.action_text AS action_text,
					historiques.dateedit AS dateedit

				FROM
					historiques
				
					
				WHERE
					historiques.dateedit ="' . $date .'"  and historiques.action="addnote" '.$where.'
					
					group by historiques.rdv ORDER BY historiques.dateedit ASC'
					;

		
			
			$db->query($sql);
			return $db->getArray();
		}
		
		function commentedrdvXday($date,$dateX,$where)
		{
			
			$db = DBFactory::getInstance();
					
				$sql = '
				SELECT DISTINCT
					historiques.id AS id,
					historiques.admin AS admin,
					historiques.rdv AS rdv,
					historiques.action AS action,
					historiques.action_text AS action_text,
					historiques.dateedit AS dateedit

				FROM
					historiques
				
					
				WHERE
					(historiques.dateedit BETWEEN "' . $date .'" and "'.$dateX.'" ) and historiques.action="addnote" '.$where.'
					
				group by historiques.rdv	ORDER BY historiques.dateedit ASC'
					;

		
			
			$db->query($sql);
			return $db->getArray();
		}
		
		
		
		function createddevisToday($date,$where)
		{
			
			$db = DBFactory::getInstance();
					
				$sql = '
				SELECT DISTINCT
					historiques.id AS id,
					historiques.admin AS admin,
					historiques.rdv AS rdv,
					historiques.action AS action,
					historiques.action_text AS action_text,
					historiques.dateedit AS dateedit

				FROM
					historiques
				
					
				WHERE
					historiques.dateedit ="' . $date .'"  and historiques.action="add_devis" '.$where.'
					
					group by historiques.id_devis ORDER BY historiques.dateedit ASC'
					;

		
			
			$db->query($sql);
			return $db->getArray();
		}
		
		function createddevisXday($date,$dateX,$where)
		{
			
			$db = DBFactory::getInstance();
					
				$sql = '
				SELECT DISTINCT
					historiques.id AS id,
					historiques.admin AS admin,
					historiques.rdv AS rdv,
					historiques.action AS action,
					historiques.action_text AS action_text,
					historiques.dateedit AS dateedit

				FROM
					historiques
				
					
				WHERE
					(historiques.dateedit BETWEEN "' . $date .'" and "'.$dateX.'" ) and historiques.action="add_devis" '.$where.'
					
				group by historiques.id_devis	ORDER BY historiques.dateedit ASC'
					;

		
			
			$db->query($sql);
			return $db->getArray();
		}
		
		
		
		
				function createdinvoiceToday($date,$where)
		{
			
			$db = DBFactory::getInstance();
					
				$sql = '
				SELECT DISTINCT
					historiques.id AS id,
					historiques.admin AS admin,
					historiques.rdv AS rdv,
					historiques.action AS action,
					historiques.action_text AS action_text,
					historiques.dateedit AS dateedit

				FROM
					historiques
				
					
				WHERE
					historiques.dateedit ="' . $date .'"  and historiques.action="add_facture" '.$where.'
					
					group by historiques.id_devis ORDER BY historiques.dateedit ASC'
					;

		
			
			$db->query($sql);
			return $db->getArray();
		}
		
		function createdinvoiceXday($date,$dateX,$where)
		{
			
			$db = DBFactory::getInstance();
					
				$sql = '
				SELECT DISTINCT
					historiques.id AS id,
					historiques.admin AS admin,
					historiques.rdv AS rdv,
					historiques.action AS action,
					historiques.action_text AS action_text,
					historiques.dateedit AS dateedit

				FROM
					historiques
				
					
				WHERE
					(historiques.dateedit BETWEEN "' . $date .'" and "'.$dateX.'" ) and historiques.action="add_facture" '.$where.'
					
				group by historiques.id_devis	ORDER BY historiques.dateedit ASC'
					;

		
			
			$db->query($sql);
			return $db->getArray();
		}
		
				function updateddevisToday($date,$where)
		{
			
			$db = DBFactory::getInstance();
					
				$sql = '
				SELECT DISTINCT
					historiques.id AS id,
					historiques.admin AS admin,
					historiques.rdv AS rdv,
					historiques.action AS action,
					historiques.action_text AS action_text,
					historiques.dateedit AS dateedit

				FROM
					historiques
				
					
				WHERE
					historiques.dateedit ="' . $date .'"  and historiques.action="update_devis" '.$where.'
					
					group by historiques.id_devis ORDER BY historiques.dateedit ASC'
					;

		
			
			$db->query($sql);
			return $db->getArray();
		}
		
		function updateddevisXday($date,$dateX,$where)
		{
			
			$db = DBFactory::getInstance();
					
				$sql = '
				SELECT DISTINCT
					historiques.id AS id,
					historiques.admin AS admin,
					historiques.rdv AS rdv,
					historiques.action AS action,
					historiques.action_text AS action_text,
					historiques.dateedit AS dateedit

				FROM
					historiques
				
					
				WHERE
					(historiques.dateedit BETWEEN "' . $date .'" and "'.$dateX.'" ) and historiques.action="update_devis" '.$where.'
					
				group by historiques.id_devis	ORDER BY historiques.dateedit ASC'
					;

		
			
			$db->query($sql);
			return $db->getArray();
		}
		
						function deleteddevisToday($date,$where)
		{
			
			$db = DBFactory::getInstance();
					
				$sql = '
				SELECT DISTINCT
					historiques.id AS id,
					historiques.admin AS admin,
					historiques.rdv AS rdv,
					historiques.action AS action,
					historiques.action_text AS action_text,
					historiques.dateedit AS dateedit

				FROM
					historiques
				
					
				WHERE
					historiques.dateedit ="' . $date .'"  and historiques.action="delete_devis" '.$where.'
					
					group by historiques.id_devis ORDER BY historiques.dateedit ASC'
					;

		
			
			$db->query($sql);
			return $db->getArray();
		}
		
		function deleteddevisXday($date,$dateX,$where)
		{
			
			$db = DBFactory::getInstance();
					
				$sql = '
				SELECT DISTINCT
					historiques.id AS id,
					historiques.admin AS admin,
					historiques.rdv AS rdv,
					historiques.action AS action,
					historiques.action_text AS action_text,
					historiques.dateedit AS dateedit

				FROM
					historiques
				
					
				WHERE
					(historiques.dateedit BETWEEN "' . $date .'" and "'.$dateX.'" ) and historiques.action="delete_devis" '.$where.'
					
				group by historiques.id_devis	ORDER BY historiques.dateedit ASC'
					;

		
			
			$db->query($sql);
			return $db->getArray();
		}
		
		
		
					function deletedinvoiceToday($date,$where)
		{
			
			$db = DBFactory::getInstance();
					
				$sql = '
				SELECT DISTINCT
					historiques.id AS id,
					historiques.admin AS admin,
					historiques.rdv AS rdv,
					historiques.action AS action,
					historiques.action_text AS action_text,
					historiques.dateedit AS dateedit

				FROM
					historiques
				
					
				WHERE
					historiques.dateedit ="' . $date .'"  and historiques.action="delete_facture" '.$where.'
					
					group by historiques.id_devis ORDER BY historiques.dateedit ASC'
					;

		
			
			$db->query($sql);
			return $db->getArray();
		}
		
		function deletedinvoiceXday($date,$dateX,$where)
		{
			
			$db = DBFactory::getInstance();
					
				$sql = '
				SELECT DISTINCT
					historiques.id AS id,
					historiques.admin AS admin,
					historiques.rdv AS rdv,
					historiques.action AS action,
					historiques.action_text AS action_text,
					historiques.dateedit AS dateedit

				FROM
					historiques
				
					
				WHERE
					(historiques.dateedit BETWEEN "' . $date .'" and "'.$dateX.'" ) and historiques.action="delete_facture" '.$where.'
					
				group by historiques.id_devis	ORDER BY historiques.dateedit ASC'
					;

		
			
			$db->query($sql);
			return $db->getArray();
		}
		
		
		
		
		
		
		
				function updatedinvoiceToday($date,$where)
		{
			
			$db = DBFactory::getInstance();
					
				$sql = '
				SELECT DISTINCT
					historiques.id AS id,
					historiques.admin AS admin,
					historiques.rdv AS rdv,
					historiques.action AS action,
					historiques.action_text AS action_text,
					historiques.dateedit AS dateedit

				FROM
					historiques
				
					
				WHERE
					historiques.dateedit ="' . $date .'"  and historiques.action="update_facture" '.$where.'
					
					group by historiques.id_devis ORDER BY historiques.dateedit ASC'
					;

		
			
			$db->query($sql);
			return $db->getArray();
		}
		
		function updatedinvoiceXday($date,$dateX,$where)
		{
			
			$db = DBFactory::getInstance();
					
				$sql = '
				SELECT DISTINCT
					historiques.id AS id,
					historiques.admin AS admin,
					historiques.rdv AS rdv,
					historiques.action AS action,
					historiques.action_text AS action_text,
					historiques.dateedit AS dateedit

				FROM
					historiques
				
					
				WHERE
					(historiques.dateedit BETWEEN "' . $date .'" and "'.$dateX.'" ) and historiques.action="update_facture" '.$where.'
					
				group by historiques.id_devis	ORDER BY historiques.dateedit ASC'
					;

		
			
			$db->query($sql);
			return $db->getArray();
		}
		
		
		
		
		
		
		
				function sendedfilesToday($date,$where)
		{
			
			$db = DBFactory::getInstance();
					
				$sql = '
				SELECT DISTINCT
					historiques.id AS id,
					historiques.admin AS admin,
					historiques.rdv AS rdv,
					historiques.action AS action,
					historiques.action_text AS action_text,
					historiques.dateedit AS dateedit

				FROM
					historiques
				
					
				WHERE
					historiques.dateedit ="' . $date .'"  and historiques.action="sendfiles" '.$where.'
					
					group by historiques.rdv ORDER BY historiques.dateedit ASC'
					;

		
			
			$db->query($sql);
			return $db->getArray();
		}
		
		function sendedfilesXday($date,$dateX,$where)
		{
			
			$db = DBFactory::getInstance();
					
				$sql = '
				SELECT DISTINCT
					historiques.id AS id,
					historiques.admin AS admin,
					historiques.rdv AS rdv,
					historiques.action AS action,
					historiques.action_text AS action_text,
					historiques.dateedit AS dateedit

				FROM
					historiques
				
					
				WHERE
					(historiques.dateedit BETWEEN "' . $date .'" and "'.$dateX.'" ) and historiques.action="sendfiles" '.$where.'
					
				group by historiques.rdv	ORDER BY historiques.dateedit ASC'
					;

		
			
			$db->query($sql);
			return $db->getArray();
		}
		
		function addcontactrdvToday($date,$where)
		{
			
			$db = DBFactory::getInstance();
					
				$sql = '
				SELECT DISTINCT
					historiques.id AS id,
					historiques.admin AS admin,
					historiques.rdv AS rdv,
					historiques.action AS action,
					historiques.action_text AS action_text,
					historiques.dateedit AS dateedit

				FROM
					historiques
				
					
				WHERE
					historiques.dateedit ="' . $date .'"  and historiques.action="addcontact" '.$where.'
					
					group by historiques.rdv ORDER BY historiques.dateedit ASC'
					;

		
			
			$db->query($sql);
			return $db->getArray();
		}
		
		
		function addcontactrdvXday($date,$dateX,$where)
		{
			
			$db = DBFactory::getInstance();
					
				$sql = '
				SELECT DISTINCT
					historiques.id AS id,
					historiques.admin AS admin,
					historiques.rdv AS rdv,
					historiques.action AS action,
					historiques.action_text AS action_text,
					historiques.dateedit AS dateedit

				FROM
					historiques
				
					
				WHERE
					(historiques.dateedit BETWEEN "' . $date .'" and "'.$dateX.'" ) and historiques.action="addcontact" '.$where.'
					
				group by historiques.rdv	ORDER BY historiques.dateedit ASC'
					;

		
			
			$db->query($sql);
			return $db->getArray();
		}
		
		
		
		function editrelancerdvToday($date,$where)
		{
			
			$db = DBFactory::getInstance();
					
				$sql = '
				SELECT DISTINCT
					historiques.id AS id,
					historiques.admin AS admin,
					historiques.rdv AS rdv,
					historiques.action AS action,
					historiques.action_text AS action_text,
					historiques.dateedit AS dateedit

				FROM
					historiques
				
					
				WHERE
					historiques.dateedit ="' . $date .'"  and historiques.action="editrelance"  and  historiques.rdv  Not in (SELECT historiques.rdv AS rdv from historiques where action="addnote" 
					or action="updatefiche" or action="add_devis" or action="sendfiles" or action="addcontact" or action="addfiche" or action="update_devis" or action="add_facture" or action="update_facture" or action="senddevismail" or action="sendfacturemail" or action="add_pv" or action="update_facture" or action="delete_facture" or action="delete_devis")      '.$where.'
					
					group by historiques.rdv ORDER BY historiques.dateedit ASC'
					;

		
			
			$db->query($sql);
			return $db->getArray();
		}
		
		
		function editrelancerdvXday($date,$dateX,$where)
		{
			
			$db = DBFactory::getInstance();
					
				$sql = '
				SELECT DISTINCT
					historiques.id AS id,
					historiques.admin AS admin,
					historiques.rdv AS rdv,
					historiques.action AS action,
					historiques.action_text AS action_text,
					historiques.dateedit AS dateedit

				FROM
					historiques
				
					
				WHERE
					(historiques.dateedit BETWEEN "' . $date .'" and "'.$dateX.'" ) and historiques.action="editrelance" and  historiques.rdv  Not in (SELECT historiques.rdv AS rdv from historiques where action="addnote" 
					or action="updatefiche" or action="add_devis" or action="sendfiles" or action="addcontact" or action="addfiche" or action="update_devis" or action="add_facture" or action="update_facture" or action="senddevismail" or action="sendfacturemail" or action="add_pv" or action="update_facture" or action="delete_facture" or action="delete_devis") '.$where.'
					
				group by historiques.rdv	ORDER BY historiques.dateedit ASC'
					;

		
			
			$db->query($sql);
			return $db->getArray();
		}
		
		
		
		
					function sendinvoiceToday($date,$where)
		{
			
			$db = DBFactory::getInstance();
					
				$sql = '
				SELECT DISTINCT
					historiques.id AS id,
					historiques.admin AS admin,
					historiques.rdv AS rdv,
					historiques.action AS action,
					historiques.action_text AS action_text,
					historiques.dateedit AS dateedit

				FROM
					historiques
				
					
				WHERE
					historiques.dateedit ="' . $date .'"  and historiques.action="sendfacturemail" '.$where.'
					
					group by historiques.id_devis ORDER BY historiques.dateedit ASC'
					;

		
			
			$db->query($sql);
			return $db->getArray();
		}
		
		function senddinvoiceXday($date,$dateX,$where)
		{
			
			$db = DBFactory::getInstance();
					
				$sql = '
				SELECT DISTINCT
					historiques.id AS id,
					historiques.admin AS admin,
					historiques.rdv AS rdv,
					historiques.action AS action,
					historiques.action_text AS action_text,
					historiques.dateedit AS dateedit

				FROM
					historiques
				
					
				WHERE
					(historiques.dateedit BETWEEN "' . $date .'" and "'.$dateX.'" ) and historiques.action="sendfacturemail" '.$where.'
					
				group by historiques.id_devis	ORDER BY historiques.dateedit ASC'
					;

		
			
			$db->query($sql);
			return $db->getArray();
		}
		
		
						function senddevisToday($date,$where)
		{
			
			$db = DBFactory::getInstance();
					
				$sql = '
				SELECT DISTINCT
					historiques.id AS id,
					historiques.admin AS admin,
					historiques.rdv AS rdv,
					historiques.action AS action,
					historiques.action_text AS action_text,
					historiques.dateedit AS dateedit

				FROM
					historiques
				
					
				WHERE
					historiques.dateedit ="' . $date .'"  and historiques.action="senddevismail" '.$where.'
					
					group by historiques.id_devis ORDER BY historiques.dateedit ASC'
					;

		
			
			$db->query($sql);
			return $db->getArray();
		}
		
		function senddevisXday($date,$dateX,$where)
		{
			
			$db = DBFactory::getInstance();
					
				$sql = '
				SELECT DISTINCT
					historiques.id AS id,
					historiques.admin AS admin,
					historiques.rdv AS rdv,
					historiques.action AS action,
					historiques.action_text AS action_text,
					historiques.dateedit AS dateedit

				FROM
					historiques
				
					
				WHERE
					(historiques.dateedit BETWEEN "' . $date .'" and "'.$dateX.'" ) and historiques.action="senddevismail" '.$where.'
					
				group by historiques.id_devis	ORDER BY historiques.dateedit ASC'
					;

		
			
			$db->query($sql);
			return $db->getArray();
		}
	}
	?>