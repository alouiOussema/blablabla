<?php
	class Pvnotes extends Model
	{
	  function getNote($prospect_id)
		{
				if (!$prospect_id) {
				return false;
			}
			$db = DBFactory::getInstance();
			$sql = '
				SELECT
					pvnotes.id,
					pvnotes.admin,
					pvnotes.id_pv,
					pvnotes.datecrea,
					pvnotes.rdv,
					pvnotes.content,
					admins.username,
					pvnotes.ismail
			    
				
				FROM
					pvnotes inner join admins on admins.id=pvnotes.admin
					
				Where pvnotes.rdv='.$prospect_id.'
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
			$sql = 'DELETE FROM pvnotes WHERE id='.$id;
			$db->query($sql);
			return true;
		}
		
	}
?>