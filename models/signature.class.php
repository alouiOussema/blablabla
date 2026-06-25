<?php

	class Signature extends Model

	{

		function getList()
		{
			
			$db = DBFactory::getInstance();
						$sql = '
				SELECT
					signatures.id AS id,
					signatures.signature as signature,
					 IF(signatures.admin=-1,"default", admins.prenom) as username,
					signatures.admin as admin
					 
				
				FROM
					signatures
					left join admins on admins.id=signatures.admin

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
				DELETE FROM signatures WHERE id='.$this->id;
			$db->query($sql);
		}
		
		

		function getTypebyId($id)
		{
			
			$db = DBFactory::getInstance();
						$sql = '
				SELECT
					type_ventes.type_vente as type_vente
				
				FROM
					type_ventes
				inner join rdzv_typeventes on rdzv_typeventes.id_typev=type_ventes.id

					 where rdzv_typeventes.id_rdv='.$id.'

				'
				;
		
			
			$db->query($sql);
			return $db->getArray();
		}

		function addrdvTypeVente($id,$type) {
		   $db = DBFactory::getInstance();
		   if (!$id || !$type)
		    return false;
		   $db->query('INSERT INTO rdzv_typeventes(id_rdv,id_typev) VALUES('.$id.', '.$db->escape($type).')');
		  }

function clearType_vente($id) {
		   if (!$id) {
		    return false;
		   }
		   $db = DBFactory::getInstance();
		   $db->query('DELETE FROM rdzv_typeventes WHERE id_rdv='.$id);
		  }
 function hasType($id_rdv,$id_type) {
 
  $db = DBFactory::getInstance();
  
  $sql = 'SELECT COUNT(id_typev) AS total FROM rdzv_typeventes WHERE id_rdv='.$db->escape($id_rdv).' AND id_typev='.$db->escape($id_type);
  //echo $sql;exit;
   $db->query($sql);
   
  return $db->getScalar();
 } 

		

	}
	?>