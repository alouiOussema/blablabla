<?php
	class Facturenotes extends Model
	{
	  function getNote($prospect_id)
		{
				if (!$prospect_id) {
				return false;
			}
			$db = DBFactory::getInstance();
			$sql = '
				SELECT
					facturenotes.id,
					facturenotes.ref,
					facturenotes.admin,
					facturenotes.id_devis,
					facturenotes.datecrea,
					facturenotes.rdv,
					facturenotes.content,
					admins.username,
					facturenotes.ismail
			    
				
				FROM
					facturenotes inner join admins on admins.id=facturenotes.admin
					
				Where facturenotes.rdv='.$prospect_id.'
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
			$sql = 'DELETE FROM facturenotes WHERE id='.$id;
			$db->query($sql);
			return true;
		}
		
	}
?>