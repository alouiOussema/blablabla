<?php
	class Diffusion extends Model
	{
		function getList($start, $count, $orderby, &$nrel, $where) 
		{
			usingModel("Admin");
			$admin = new Admin();
			$admin->get($_SESSION['uid']);
		
			if($admin->user_type==4)
			$where.=" and diffusions.admin=".$admin->id;
			$db = DBFactory::getInstance();
			$join = "LEFT JOIN diffusions_groupes ON diffusions_groupes.id_diffusion=diffusions.id";
			if($_REQUEST["group"])
			{
				$cond = 'and diffusions_groupes.id_groupe = "'.$_REQUEST["group"].'"';
			}
			else
			{
				usingModel("Groupe");
				usingModel("Admins_groupe");
				$groupe = new Groupe();
				$admins_groupe = new Admins_groupe();
				$groupes = $groupe->getArray();
				$cond = "";
				foreach ($groupes as $gr)
				{ 
					if($admins_groupe->hasGroup($_SESSION["uid"],$gr["id"]))
					{
						if($cond)
						$cond .= ' or diffusions_groupes.id_groupe = "'.$gr["id"].'" ';
						else
						$cond .= ' and ( diffusions_groupes.id_groupe = "'.$gr["id"].'"';
					}
				}
				$cond .= ")";
			}
			$sql = '
				SELECT
					distinct diffusions.id AS id,
					diffusions.nom AS clientname,
					diffusions.company AS company,
					diffusions.reg_date AS reg_date,
					diffusions.mailsent AS enabled,
					diffusions.email AS email,
					diffusions_groupes.id_groupe as groupe
					
				FROM
					diffusions
			 	'.$join." ".$where." ".$cond.' 
				ORDER BY id DESC
				';
				
				$limit = ' LIMIT '.$start.', '.$count;
			
			$db->query($sql);
			$nrel = $db->getNumRows();

			$db->query($sql.$limit);
			$_SESSION['last_user_search'] = $where;
			return $db->getArray();
		}
		function clearGroupe($id) 
		{
			if (!$id)
			return false;
			$db = DBFactory::getInstance();
			$db->query('DELETE FROM diffusions_groupes WHERE id_diffusion='.$id);
		}
		function addDiffsionGroupe($id,$groupe) 
		{
			
			$db = DBFactory::getInstance();
			if (!$id || !$groupe)
			return false;
			$db->query('INSERT INTO diffusions_groupes(id_diffusion,id_groupe) VALUES('.$id.', '.$db->escape($groupe).')');
		}
		function hasGroupe($id,$groupe) 
		{
			if (!$id || !$groupe)
			return false;
			$db = DBFactory::getInstance();
			$sql = 'SELECT COUNT(id_groupe) AS total FROM diffusions_groupes WHERE id_diffusion='.$db->escape($id).' AND id_groupe='.$db->escape($groupe);
			$db->query($sql);
			return $db->getScalar();
		}
		function getList1($start, $count) 
		{
			$db = DBFactory::getInstance();
			$join = "inner JOIN diffusions_groupes ON diffusions_groupes.id_diffusion=diffusions.id";
			if($_REQUEST["group"])
			{
				$cond = 'and diffusions_groupes.id_groupe = "'.$_REQUEST["group"].'"';
			}
			else
			{
				usingModel("Groupe");
				usingModel("Admins_groupe");
				$groupe = new Groupe();
				$admins_groupe = new Admins_groupe();
				$groupes = $groupe->getArray();
				$cond = "";
				foreach ($groupes as $gr)
				{ 
					if($admins_groupe->hasGroup($_SESSION["uid"],$gr["id"]))
					{
						if($cond)
						$cond .= ' or diffusions_groupes.id_groupe = "'.$gr["id"].'" ';
						else
						$cond .= ' and ( diffusions_groupes.id_groupe = "'.$gr["id"].'"';
					}
				}
				$cond .= ")";
			}
			$sql = '
				SELECT
					diffusions.id AS id,
					diffusions.nom AS clientname,
					diffusions.company AS company,
					diffusions.reg_date AS reg_date,
					diffusions.mailsent AS enabled,
					diffusions.email AS email
					
				FROM
					diffusions
			 	'.$join." ".$where." ".$cond.' 
				ORDER BY id DESC
				';
				
				$limit = ' LIMIT '.$start.', '.$count;
				
			$db->query($sql.$limit);
			
			$_SESSION['last_user_search'] = $where;
			return $db->getArray();
		}
	}
?>