<?php
	class Facture_row extends Model
	{
	 function delete($id)
		{
			if (!$id)
			{
				return false;
			}
			$db = DBFactory::getInstance();
			$sql = 'DELETE FROM facture_rows WHERE id='.$id;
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
			$sql = 'DELETE  FROM facture_rows WHERE id_devis='.$id;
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
					facture_rows.*
			    
				
				FROM
					facture_rows
					
				Where facture_rows.id_devis='.$id.'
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
					SUM(facture_rows.prix_ht) as total
			    
				
				FROM
					facture_rows
					
				Where facture_rows.id_devis='.$id.'';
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
			$sql = 'DELETE  FROM facture_rows WHERE id='.$id;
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
					count(facture_rows.id) as total
			    
				
				FROM
					facture_rows
					
				Where facture_rows.id_devis='.$id.' and facture_rows.remise <>0';
			$db->query($sql);
			return $db->getScalar();
		}
		
	
	}
?>