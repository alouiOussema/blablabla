<?php
	class Controller extends Model
	{
			function getList()
		{
			$db = DBFactory::getInstance();
			$sql = '
				SELECT
					controllers.id AS id,
					controllers.title AS title
	
				FROM
					controllers
			';
			$db->query($sql);
			return $db->getArray();
		}
		
	}
?>