<?php

	class Rdv_groupe extends Model

	{

		  function getrdvGroupes($id)
		{
				if (!$id) {
				return false;
			}
			$db = DBFactory::getInstance();
			$sql = '
				SELECT
					rdv_groupes.id as id,
					rdv_groupes.id_rdv as rdv,
					rdv_groupes.id_groupe as id_groupe,
					groupes.name as name
					
					
			    
				
				FROM
					rdv_groupes inner join groupes on rdv_groupes.id_groupe=groupes.id 
					
				Where rdv_groupes.id_rdv='.$id.'
			
			';
			
			$db->query($sql);
		
			return $db->getArray();
		}
	}

?>