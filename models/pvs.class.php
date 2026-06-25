<?php
	class Pvs extends Model
	{
	  function getrdvpv($prospect_id)
		{
				if (!$prospect_id) {
				return false;
			}
			$db = DBFactory::getInstance();
			$sql = '
				SELECT
					pvs.*
			    
				
				FROM
					pvs
					
				Where pvs.prospect_id='.$prospect_id.'
				ORDER BY id DESC
			
			';
			//var_dump($sql);exit;
			$db->query($sql);
		
			return $db->getArray();
		}
		function getList($start, $count, $orderby, &$nrel, $where)
		{
				
	
			$db = DBFactory::getInstance();
			if(!$_POST["group"])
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
						$cond .= ' or pvs.groupe_id = "'.$gr["id"].'" ';
						else
						$cond .= ' and ( pvs.groupe_id = "'.$gr["id"].'"';
					}
				}
				if($cond)
				$cond .= ")";
			}
			$sql = '
				SELECT
					pvs.id AS id,
					pvs.date_update as date_update,
					pvs.date_rdv as date_rdv,
					pvs.nom as nom,
					pvs.prenom as prenom,
					pvs.prospect_id as id_prospect,
					pvs.groupe_id as id_groupe,
					rendezvous.identite,
					groupes.name as name
				
			
										
			';
			$from = '
				FROM
					pvs inner join groupes on groupes.id=pvs.groupe_id
					inner join rendezvous on pvs.prospect_id=rendezvous.id
					'.$where.'  '.$cond.'  
				';
			
			
			
			
			
			
			$from .= '
			
				
				ORDER BY pvs.id DESC
				
			';
			
			$limit = ' LIMIT '.$start.', '.$count.'';
				
			$db->query($sql.$from);
			
			$nrel = $db->getNumRows();
			$db->query($sql.$from.$limit);
		
			return $db->getArray();
		}
		
		
		
		  function getMaxnumDevis($groupe_id)
		{
			$date=date('Y-m-d');
			$date1=explode("-",$date);
			$mois=$date1[1];
			$an=$date1[0];
			
			$db = DBFactory::getInstance();
			$sql = '
				SELECT
				MAX(devis.num_devis) as num_devis
			    
				
				FROM
					devis
					
				Where devis.an='.$an.' and devis.mois='.$mois.' and groupe_id='.$groupe_id.'
			
			';
			//var_dump($sql);exit;
			$db->query($sql);
		//$tab=$db->getArray();
			return $db->getScalar();;
		}
		function getListRefs($groupes)

		{
			$db = DBFactory::getInstance();
			$condition="";
						if(!empty($groupes)){
							foreach ($groupes as  $value) {
								if($condition=="") 
								$condition.=' where ( pvs.groupe_id = "'.$value[1].'" ';
							else 
								$condition.=' or pvs.groupe_id  = "'.$value[1].'" ';
						}
						if($condition!="") $condition.=')';
			}
			$sql = '

				SELECT

					pvs.id AS ref
			
				FROM

					pvs 

					'.$condition.' 

				';
			$db->query($sql);
		
			return $db->getArray();

		}
		function delete($id)
		{
			if (!$id)
			{
				return false;
			}
			$db = DBFactory::getInstance();
			$sql = 'DELETE FROM pvs WHERE id='.$id;
			$db->query($sql);
			return true;
		}
	}
?>