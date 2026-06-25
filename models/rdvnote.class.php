<?php
	class Rdvnote extends Model
	{
	  function getnotes()
		{
				if (!$this->rdv) {
				return false;
			}
			$db = DBFactory::getInstance();
			$sql = '
				SELECT
					rdvnotes.id AS id,
			    rdvnotes.content AS  content,
				    admins.username AS  admin,
					rdvnotes.datecrea AS  datecrea
				
				FROM
					rdvnotes
					LEFT JOIN admins ON admins.id=rdvnotes.admin
				Where rdvnotes.rdv='.$this->rdv.'
				ORDER BY datecrea DESC
			
			';
			//var_dump($sql);exit;
			$db->query($sql);
		
			return $db->getArray();
		}
	}
?>