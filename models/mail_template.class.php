<?php
class Mail_template extends Model 
{
	/**
	 * Get the mail template
	 *
	 * @param string $templatename
	 * @return  array("subject"=> subject , "content" => content)
	 * @static 
	 */
	function getTemplate($templatename)
	{
		$tpl = new Mail_template();
		$tpl->name = $templatename;
		$tpl->findFirst();
		return array("subject" => $tpl->subject, "content" => $tpl->content);
	}
	function getmail() 
		{
			$db = DBFactory::getInstance();
			$nrel = $this->getCount();
			$sql = '
				SELECT
					*
				FROM mail_templates
			';
			
			$db->query($sql);
			
			return $db->getArray();
		}
		
		function getMailByUser($groupes,$type) 
		{
			if(!$groupes)
			return;
			$where = "";
			foreach($groupes as $groupe)
			{
				if($where)
				$where .=" or groupe =".$groupe["id_groupe"];
				else
				$where .=" and ( groupe =".$groupe["id_groupe"];
			}
			$where .=") ";
			$db = DBFactory::getInstance();
			$nrel = $this->getCount();
			$sql = '
				SELECT
					*
				FROM mail_templates
				where type = '.$type." ".$where;
			
			$db->query($sql);
			
			return $db->getArray();
		}
	
		function getmailmanuelle() 
		{
			$db = DBFactory::getInstance();
			$nrel = $this->getCount();
			$sql = '
				SELECT
					*
				FROM mail_templates
				where type !=1
			';
			
			$db->query($sql);
			
			return $db->getArray();
		}
			function getdevismail() 
		{
			$db = DBFactory::getInstance();
			$nrel = $this->getCount();
			$sql = '
				SELECT
					*
				FROM mail_templates where name="devismail"
			';
			
			$db->query($sql);
			$tab=$db->getArray();
			return $tab[0];
		}
		
			function getddocumentsmail() 
		{
			$db = DBFactory::getInstance();
			$nrel = $this->getCount();
			$sql = '
				SELECT
					*
				FROM mail_templates where name="documentsmail"
			';
			
			$db->query($sql);
			$tab=$db->getArray();
			return $tab[0];
		}
			function getRenewmail() 
		{
			$db = DBFactory::getInstance();
			$nrel = $this->getCount();
			$sql = '
				SELECT
					*
				FROM mail_templates where name="relancerenouvellement"
			';
			
			$db->query($sql);
			$tab=$db->getArray();
			return $tab[0];
		}
			function getisRenewmail() 
		{
			$db = DBFactory::getInstance();
			$nrel = $this->getCount();
			$sql = '
				SELECT
					*
				FROM mail_templates where name="relancerreactivation"
			';
			
			$db->query($sql);
			$tab=$db->getArray();
			return $tab[0];
		}
			function getfacturemail() 
		{
			$db = DBFactory::getInstance();
			$nrel = $this->getCount();
			$sql = '
				SELECT
					*
				FROM mail_templates where name="facturemail"
			';
			
			$db->query($sql);
			$tab=$db->getArray();
			return $tab[0];
		}
			function getpvmail() 
		{
			$db = DBFactory::getInstance();
			$nrel = $this->getCount();
			$sql = '
				SELECT
					*
				FROM mail_templates where name="pvmail"
			';
			
			$db->query($sql);
			$tab=$db->getArray();
			return $tab[0];
		}
		
	
}
?>