<?php
	class Admins_groupe extends Model
	{
		//get the list of controllers and flag that tells if admin has access to it or not
		function clearAdmin_groupe($id) {
		   if (!$id) {
		    return false;
		   }
		   $db = DBFactory::getInstance();
		   $db->query('DELETE FROM admins_groupes WHERE id_user='.$id);
		  }
		function addadminGroup($id,$group) {
		   $db = DBFactory::getInstance();
		   if (!$id || !$group)
		    return false;
		   $db->query('INSERT INTO admins_groupes(id_user,id_groupe) VALUES('.$id.', '.$db->escape($group).')');
		  }


 function hasGroup($id_user,$id_group) {
 
  $db = DBFactory::getInstance();
  
  $sql = 'SELECT COUNT(id_groupe) AS total FROM admins_groupes WHERE id_user='.$db->escape($id_user).' AND id_groupe='.$db->escape($id_group);
  //echo $sql;exit;
   $db->query($sql);
   
  return $db->getScalar();
 } 


 	public static function getAdminGroups($id)
		{
			$db = DBFactory::getInstance();
			$sql = '
				SELECT
					admins_groupes.id AS id,
					admins_groupes.id_groupe AS id_groupe
					
				FROM
					admins_groupes
				where id_user="'.$id.'"
			';
			$db->query($sql);
			return $db->getArray();
		}
	}
?>