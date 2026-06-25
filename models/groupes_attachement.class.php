<?php
	class Groupes_attachement extends Model
	{
	 
		function getList($start, $count, $orderby, &$nrel, $where)
		{		
	$cond = "";
			$db = DBFactory::getInstance();

			$sql = '
				SELECT
					groupes_attachements.id AS id,
					groupes_attachements.name as name,
					groupes_attachements.title as title,
					groupes_attachements.groupe_id as id_groupe,
					groupes.name as groupe
				
			
										
			';
			$from = '
				FROM
					groupes_attachements inner join groupes on groupes.id=groupes_attachements.groupe_id
					'.$where.' 
				';
			
			
			
			
			
			
			$from .= '
			
				
				ORDER BY groupes_attachements.id ASC
				
			';
			
			$limit = ' LIMIT '.$start.', '.$count.'';
			$db->query($sql.$from);
			
			$nrel = $db->getNumRows();
			$db->query($sql.$from.$limit);
		
			return $db->getArray();
		}
		
		
		
		function delete($id)
		{
			if (!$id)
			{
				return false;
			}
			$db = DBFactory::getInstance();
			$sql = 'DELETE FROM groupes_attachements WHERE id='.$id;
			$db->query($sql);
			return true;
		}
		
		
		
	function getGroupesAttachements($groupes){

		$db = DBFactory::getInstance();
				$cond = "";
				
				if(count($groupes)<=1)
				{
					$cond='groupes_attachements.groupe_id = "'.$groupes[0].'"';
				}
				else{
				for($i=0;$i<count($groupes);$i++)
				{ 
						if($cond)
						$cond .= ' or groupes_attachements.groupe_id = "'.$groupes[$i].'" ';
						else
						$cond .= 'groupes_attachements.groupe_id = "'.$groupes[$i].'"';
				
				}
				}
			
				
				$where="";
				if($cond!="") $where="where ".$cond;
				
				$sql = '
				SELECT
					groupes_attachements.id AS id,
					groupes_attachements.title as title,
					groupes_attachements.name as name,
					groupes_attachements.groupe_id as id_groupe,
					groupes.name as groupe
					
			
										
			';
			$from = '
				FROM
					groupes_attachements inner join groupes on groupes.id=groupes_attachements.groupe_id
					'.$where;
		
				$db->query($sql.$from);
			return $db->getArray();
			
			
			}
			function getListRefs($groupes)

		{
			$db = DBFactory::getInstance();
			$condition="";
						if(!empty($groupes)){
							foreach ($groupes as  $value) {
								if($condition=="") 
								$condition.=' where ( groupes_attachements.groupe_id = "'.$value[1].'" ';
							else 
								$condition.=' or groupes_attachements.groupe_id  = "'.$value[1].'" ';
						}
						if($condition!="") $condition.=')';
			}
			$sql = '

				SELECT

					groupes_attachements.id AS id
			
				FROM

					groupes_attachements 

					'.$condition.' 

				';
			$db->query($sql);
		
			return $db->getArray();

		}
	}
?>