<?php
	class Rdv_file extends Model
	{
		function getfiles($id){
			$db = DBFactory::getInstance();
			
			$sql = '
				SELECT
				 	rdv_files.id As id,
					rdv_files.filename As filename,
					rdv_files.rdv as rdv,
					rdv_files.date_add as date_add
				FROM
					rdv_files 					
				Where
					rdv_files.rdv='.$id;

			$db->query($sql);
			return $db->getArray();
		}
	}
	?>