<?php
	class Devisnotes extends Model
	{
	  function getNote($prospect_id)
		{
				if (!$prospect_id) {
				return false;
			}
			$db = DBFactory::getInstance();
			$sql = '
				SELECT
					devisnotes.id,
					devisnotes.ref,
					devisnotes.admin,
					devisnotes.id_devis,
					devisnotes.datecrea,
					devisnotes.rdv,
					devisnotes.content,
					admins.username,
					devisnotes.ismail
			    
				
				FROM
					devisnotes inner join admins on admins.id=devisnotes.admin
					
				Where devisnotes.rdv='.$prospect_id.'
				ORDER BY id DESC
			
			';
			//var_dump($sql);exit;
			$db->query($sql);
		
			return $db->getArray();
		}
		function delete($id)
		{
			if (!$id)
			{
				return false;
			}
			$db = DBFactory::getInstance();
			$sql = 'DELETE FROM devisnotes WHERE id='.$id;
			$db->query($sql);
			return true;
		}
		
	}
?>