<?php
	class Pv_presents extends Model
	{
		
		function getpresents1($pv_id)
		{
				if (!$pv_id) {
				return false;
			}
			$db = DBFactory::getInstance();
			$sql = '
				SELECT
					pv_presents.id,
					pv_presents.id_pv,
					pv_presents.nomprenom,
					pv_presents.fonction,
					pv_presents.type
			    
				
				FROM
					pv_presents 
					
				Where pv_presents.id_pv='.$pv_id.' and pv_presents.type=1
				ORDER BY id DESC
			
			';
			//var_dump($sql);exit;
			$db->query($sql);
		
			return $db->getArray();
		}
		function getpresents2($pv_id)
		{
				if (!$pv_id) {
				return false;
			}
			$db = DBFactory::getInstance();
			$sql = '
				SELECT
					pv_presents.id,
					pv_presents.id_pv,
					pv_presents.nomprenom,
					pv_presents.fonction,
					pv_presents.type
			    
				
				FROM
					pv_presents 
					
				Where pv_presents.id_pv='.$pv_id.' and pv_presents.type=2
				ORDER BY id ASC
			
			';
			//var_dump($sql);exit;
			$db->query($sql);
		
			return $db->getArray();
		}
		 function deletePresents($id)
		{
			if (!$id)
			{
				return false;
			}
			$db = DBFactory::getInstance();
			$sql = 'DELETE  FROM pv_presents WHERE id_pv='.$id;
			$db->query($sql);
			return true;
		}
	}
	?>