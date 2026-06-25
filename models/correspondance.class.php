<?php
class Correspondance extends Model 
{
	function getClientcorrespondances($user)

	{

		if (!$user)

		{

			return array();

		}

		$db = DBFactory::getInstance();

		$sql = '

			SELECT

				correspondances.id AS id,
				DATE_FORMAT(correspondances.datesend , "%d.%m.%Y") AS datesend ,
				correspondances.email AS email ,
				correspondances.sujet AS sujet 
				  
         

			FROM

				correspondances
            
			WHERE correspondances.user='.$user.'

  		order by correspondances.datesend  DESC

		';

		

		$db->query($sql);

		return $db->getArray();

	}
	
}
?>