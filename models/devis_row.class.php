<?php
	class Devis_row extends Model
	{
	 function delete($id)
		{
			if (!$id)
			{
				return false;
			}
			$db = DBFactory::getInstance();
			$sql = 'DELETE FROM devis_rows WHERE id='.$id;
			$db->query($sql);
			return true;
		}

		 function deleteRows($id)
		{
			if (!$id)
			{
				return false;
			}
			$db = DBFactory::getInstance();
			$sql = 'DELETE  FROM devis_rows WHERE id_devis='.$id;
			$db->query($sql);
			return true;
		}
			 function getRows($id)
		{
			if (!$id)
			{
				return false;
			}
			$db = DBFactory::getInstance();
			$sql = 'SELECT
					devis_rows.*
			    
				
				FROM
					devis_rows
					
				Where devis_rows.id_devis='.$id.'
				ORDER BY id ASC';
			$db->query($sql);
			return $db->getArray();
		}
			 function getTotalHT($id)
		{
			if (!$id)
			{
				return false;
			}
			$db = DBFactory::getInstance();
			$sql = 'SELECT
					SUM(devis_rows.prix_ht) as total
			    
				
				FROM
					devis_rows
					
				Where devis_rows.id_devis='.$id.'';
			$db->query($sql);
			return $db->getScalar();
		}
		 function deleteRow($id)
		{
			if (!$id)
			{
				return false;
			}
			$db = DBFactory::getInstance();
			$sql = 'DELETE  FROM devis_rows WHERE id='.$id;
			$db->query($sql);
		}
		
		 function getCountRemise($id)
		{
			if (!$id)
			{
				return false;
			}
			$db = DBFactory::getInstance();
			$sql = 'SELECT
					count(devis_rows.id) as total
			    
				
				FROM
					devis_rows
					
				Where devis_rows.id_devis='.$id.' and devis_rows.remise <>0';
			$db->query($sql);
			return $db->getScalar();
		}
	}
?>