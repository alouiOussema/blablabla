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
				case "id":
					$o = ' rendezvous.id';
					break;
				case "identité":
					$o = 'rendezvous.identite';
					break;			
				default:
					$o = 'rendezvous.identite';
					break;
			}
			$o .= ' '.$parts[1];
			$db = DBFactory::getInstance();
			
			$sql = '
				SELECT
					rendezvous.id AS id,
					rendezvous.identite AS identite,
					rendezvous.dateadded AS  date, 
					rendezvous.but_visit AS but_visit,
					rendezvous.soncas AS soncas,
					rendezvous.prix AS prix, 
					rendezvous.element_recuperer AS element_recuperer, 
					rendezvous.name_respensable AS name_respensable,
					rendezvous.telephone AS telephone,
					rendezvous.mail AS mail, 
					rendezvous.mensualite AS mensualite, 
					rendezvous.budget_communication AS budget_communication,
					rendezvous.tremplins AS tremplins,
					rendezvous.pack_page AS pack_page, 
					rendezvous.a_recuperer AS a_recuperer, 
					rendezvous.note AS note,
					rendezvous.statut AS statut,
						rendezvous.voir AS voir,
						rendezvous.horaire AS horaire
										
			';
			$from = '
				FROM
					rendezvous
					'.$where.' 
				';
			
			$from .= '
			
				GROUP BY rendezvous.id
				ORDER BY rendezvous.dateadded DESC, rendezvous.id DESC
				
			';
			
			$limit = ' LIMIT '.$start.', '.$count.'';
				
			$db->query($sql.$from);
			
			$nrel = $db->getNumRows();
			$db->query($sql.$from.$limit);
			
			return $db->getArray();
		}
		
		
}