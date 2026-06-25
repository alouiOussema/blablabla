<?php
	class Docrendezvous extends Model
	{
		var $search;
		
		/**
		 * Get the product list for the listing, optionally filtering by $this->search
		 *  used in admin
		 * @param int $start
		 * @param int $count
		 * @param string $orderby
		 * @param int $nrel
		 * @param string $where
		 * @return array
		 */
		function getList($start, $count, $orderby, &$nrel, $where)
		{
			
			$parts = explode(" ",$orderby);
			switch (trim($parts[0]))
			{
				default:
					$o = ' docrdvs.id';
					break;
				
			}
			$o .= ' '.$parts[1];
			$db = DBFactory::getInstance();
			
			$sql = '
				SELECT
					docrdvs.id AS id,
					docrdvs.id_rdv AS id_rdv,
					docrdvs.name AS  name, 
					docrdvs.title AS title,
					docrdvs.dateadded AS dateadded
			';
			$from = '
				FROM
					docrdve
					WHERE docrdvs.id_rdv ='.$_GET['id'].'';
			
			$from .= '
			
				
				ORDER BY docrdvs.id DESC
				
			';
			
			$limit = ' LIMIT '.$start.', '.$count.'';
				
			$db->query($sql.$from);
			
			$nrel = $db->getNumRows();
			$db->query($sql.$from.$limit);
			
			return $db->getArray();
		}
		
		
}