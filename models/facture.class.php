<?php
	class Facture extends Model
	{
	  function getrdvpfactures($prospect_id)
		{
				if (!$prospect_id) {
				return false;
			}
			$db = DBFactory::getInstance();
			$sql = '
				SELECT
					factures.*
			    
				
				FROM
					factures
					
				Where factures.prospect_id='.$prospect_id.'
				ORDER BY id DESC
			
			';
			//var_dump($sql);exit;
			$db->query($sql);
		
			return $db->getArray();
		}
		  function getRdvFactureProforma($prospect_id)
		{
				if (!$prospect_id) {
				return false;
			}
			$db = DBFactory::getInstance();
			$sql = '
				SELECT
					factures.*
			    
				
				FROM
					factures
					
				Where factures.prospect_id='.$prospect_id.' and factures.ref="Proforma" and factures.mois=MONTH(CURRENT_DATE()) 
				ORDER BY id DESC
			
			';
			//echo $sql;exit;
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
						$cond .= ' or factures.groupe_id = "'.$gr["id"].'" ';
						else
						$cond .= ' and ( factures.groupe_id = "'.$gr["id"].'"';
					}
				}
				if($cond)
				$cond .= ")";
			}
			
	
						//$cond .= ' and factures.statut=1';

			
			$sql = '
				SELECT
					factures.id AS id,
					factures.date as date,
					factures.ref as ref,
					factures.nom as nom,
					factures.prenom as prenom,
					factures.tht as ht,
					factures.tva_val as tva_val,
					factures.ttc as ttc,
					factures.remise as remise,
					factures.date_facturation as date_facturation,
					factures.id_devis as id_devis,
					factures.tht_ss_remise as tht_ss_remise,
					factures. ttc_ss_remise as ttc_ss_remise,
					factures.prospect_id as id_prospect,
					factures.groupe_id as id_groupe,
					facture_statuses.status as status,
					rendezvous.identite,
					groupes.name as name
				
			
										
			';
			$from = '
				FROM
					factures inner join groupes on groupes.id=factures.groupe_id
					inner join rendezvous on factures.prospect_id=rendezvous.id
					left join facture_statuses on facture_statuses.id=factures.statut
					'.$where.'  '.$cond.'  
				';
			
			
			
			
			
			
			$from .= '
			
				
				ORDER BY factures.id DESC
				
			';
			
			$limit = ' LIMIT '.$start.', '.$count.'';
				//echo $sql.$from;exit;
			$db->query($sql.$from);
			
			$nrel = $db->getNumRows();
			$db->query($sql.$from.$limit);
		
			return $db->getArray();
		}
		
		
		
		  function getMaxnumfactures($date_fact)
		{
			//$date=date('Y-m-d');
			$date1=explode("-",$date_fact);
			$mois=$date1[1];
			$an=$date1[0];
			
			$db = DBFactory::getInstance();
			$sql = '
				SELECT
				MAX(factures.num_facture) as num_facture
			    
				
				FROM
					factures
					
				Where factures.an='.$an.'
			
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
								$condition.=' where ( factures.groupe_id = "'.$value[1].'" ';
							else 
								$condition.=' or factures.groupe_id  = "'.$value[1].'" ';
						}
						if($condition!="") $condition.=')';
			}
			$sql = '

				SELECT

					factures.ref AS ref
			
				FROM

					factures 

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
			$sql = 'DELETE FROM factures WHERE id='.$id;
			$db->query($sql);
			return true;
		}
	}
?>