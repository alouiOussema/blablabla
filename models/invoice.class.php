<?php
	class Invoice extends Model
	{
	  function getinvoices()
		{
				if (!$this->rdv) {
				return false;
			}
			$db = DBFactory::getInstance();
			$sql = '
				SELECT
					invoices.id AS id,
			   		invoices.rdv AS rdv,
					invoices.nbfacture AS nbfacture,
					invoices.datefacture AS datefacture,
					invoices.montant AS montant,
					invoices.file1 AS file1,
				    admins.username AS  admin,
					invoices.datecrea AS  datecrea
				
				FROM
					invoices
					LEFT JOIN admins ON admins.id=invoices.admin
				Where invoices.rdv='.$this->rdv.'
				ORDER BY datecrea DESC
			
			';
			//var_dump($sql);exit;
			$db->query($sql);
		
			return $db->getArray();
		}
	}
?>