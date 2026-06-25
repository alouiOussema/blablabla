<?php
class Categmessage extends Model 
{

function getList($start, $count, $orderby, &$nrel, $where) 
		{
			
	//	
			$db = DBFactory::getInstance();
			$sql = '
		SELECT COUNT(*) AS total  from categmessages
			';
			
			$db->query($sql);
			$nrel = $db->getScalar();
			$sql = '
				SELECT
					categmessages.id AS id,
					categmessages.name AS name
																									
			';			
			$from = '
				FROM
					categmessages	
				
				';
			if ($this->search)
			{
				$search = $db->escape($this->search);
				$from .= ' 
					where
					categmessages.name LIKE "%'.$search.'%"					
				';
			}
			
			
			$from .= '
				GROUP BY categmessages.id				
			';
			
			
			
			$limit = ' LIMIT '.$start.', '.$count.'';
			$db->query($sql.$from);
			$nrel = $db->getNumRows();
			$db->query($sql.$from.$limit);
			return $db->getArray();
				}
	function getFormatedArray()
	{
		$db = DBFactory::getInstance();
		$sql = 'SELECT id, name FROM categmessages';
		$db->query($sql);
		$array = array();
		while ($row = $db->nextRecord()) {
			$array[$row['id']] = $row['name'];
		}
		return $array;
	}
	
	/*function delete($id=null)
	{
		if (!$id)
		{
			$id = $this->id;
		}
		if (!$id)
		{
			return false;
		}
		$db = DBFactory::getInstance();
		$sql = '
			DELETE FROM transport_country_links WHERE country='.$id.';
		';
		$db->query($sql);
		return parent::delete($id);
	}*/
}
?>
