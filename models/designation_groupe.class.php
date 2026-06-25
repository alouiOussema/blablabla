<?php
	class Designation_groupe extends Model
	{
		function clearDesignation_groupe($id) {
		   if (!$id) {
		    return false;
		   }
		   $db = DBFactory::getInstance();
		   $db->query('DELETE FROM designation_groupes WHERE designation_id='.$id);
		  }
		function addDesignationGroup($id,$group) {
		   $db = DBFactory::getInstance();
		   if (!$id || !$group)
		    return false;
		   $db->query('INSERT INTO designation_groupes(designation_id,groupe_id) VALUES('.$id.', '.$db->escape($group).')');
		  }


 function hasGroup($designation_id,$id_group) {
 
  $db = DBFactory::getInstance();
  
  $sql = 'SELECT COUNT(groupe_id) AS total FROM designation_groupes WHERE designation_id='.$db->escape($designation_id).' AND groupe_id='.$db->escape($id_group);

   $db->query($sql);
   
  return $db->getScalar();
 } 


 	public static function getDesignationGroups($id)
		{
			$db = DBFactory::getInstance();
			$sql = '
				SELECT
					designation_groupes.id AS id,
					designation_groupes.groupe_id AS groupe_id
					
				FROM
					designation_groupes
				where designation_id="'.$id.'"
			';
			$db->query($sql);
			return $db->getArray();
		}
public static function getDesignationByGroups()
		{
			$db = DBFactory::getInstance();
			$sql = '
				SELECT Distinct
					min(designations.id) as id,
					designation_groupes.id AS id_gr,
					designation_groupes.groupe_id AS groupe_id,
					designations.name as name
					
					
				FROM
					designation_groupes inner join designations on designations.id=designation_groupes.designation_id GROUP BY designations.id
				
			';
			//echo $sql;exit;
			$db->query($sql);
			return $db->getArray();
		}
	}
?>