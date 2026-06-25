<?php

	class Rdvlist extends Model

	{

			function getList($start, $count, $orderby, &$nrel, $where) 

		{

			$db = DBFactory::getInstance();

			$nrel = $this->getCount();

			$sql = '

				SELECT

					rdvlists.id AS id,

				    rdvlists.name AS  name,

					rdvlists.enabled AS enabled

				FROM

					rdvlists

				'.$where.'

				ORDER BY '.$orderby.'

				LIMIT '.$start.', '.$count.'

			';

			

			$db->query($sql);

		

			return $db->getArray();

		}
function getRdvLists() 

		{

			$db = DBFactory::getInstance();

			$nrel = $this->getCount();

			$sql = '

				SELECT

					rdvlists.id AS id,

				    rdvlists.name AS  name,

					rdvlists.enabled AS enabled

				FROM

					rdvlists

			';

			

			$db->query($sql);

			return $db->getArray();

		}
		function enabledisable() {

			if (!$this->id) {

				return false;

			}

			$this->enabled = $this->enabled ? 0 : 1;

			$this->save();

		}

		


function delete()
		{
			if (!$this->id)
			{
				return false;
			}
			$db = DBFactory::getInstance();
			$sql = '
				DELETE FROM rdvlists WHERE id='.$this->id;
			$db->query($sql);
		}
		
		

	}

?>