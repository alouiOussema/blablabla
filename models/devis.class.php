<?php
	class Devis extends Model
	{
	  function getrdvpdevis($prospect_id)
		{
				if (!$prospect_id) {
				return false;
			}
			$db = DBFactory::getInstance();
			$sql = '
				SELECT
					devis.*
			    
				
				FROM
					devis
					
				Where devis.prospect_id='.$prospect_id.'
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
						$cond .= ' or devis.groupe_id = "'.$gr["id"].'" ';
						else
						$cond .= ' and ( devis.groupe_id = "'.$gr["id"].'"';
					}
				}
				if($cond)
				$cond .= ")";
			}
			$sql = '
				SELECT
					devis.id AS id,
					devis.date as date,
					devis.ref as ref,
					devis.nom as nom,
					devis.prenom as prenom,
					devis.tht as ht,
					devis.ttc as ttc,
					devis.remise as remise,
					devis.tht_ss_remise as tht_ss_remise,
					devis. ttc_ss_remise as ttc_ss_remise,
					devis.prospect_id as id_prospect,
					devis.groupe_id as id_groupe,
					rendezvous.identite,
					groupes.name as name
				
			
										
			';
			$from = '
				FROM
					devis inner join groupes on groupes.id=devis.groupe_id
					inner join rendezvous on devis.prospect_id=rendezvous.id
					'.$where.'  '.$cond.'  
				';
			
			
			
			
			
			
			$from .= '
			
				
				ORDER BY devis.id DESC
				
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
								$condition.=' where ( devis.groupe_id = "'.$value[1].'" ';
							else 
								$condition.=' or devis.groupe_id  = "'.$value[1].'" ';
						}
						if($condition!="") $condition.=')';
			}
			$sql = '

				SELECT

					devis.ref AS ref
			
				FROM

					devis 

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
			$sql = 'DELETE FROM devis WHERE id='.$id;
			$db->query($sql);
			return true;
		}
	}
?>