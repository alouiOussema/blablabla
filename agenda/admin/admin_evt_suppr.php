<?php
  /**************************************************************************\
  * Phenix Agenda                                                            *
  * http://phenix.gapi.fr                                                    *
  * Written by    Stephane TEIL            <phenix-agenda@laposte.net>       *
  * Contributors  Christian AUDEON (Omega) <christian.audeon@gmail.com>      *
  *               Maxime CORMAU (MaxWho17) <maxwho17@free.fr>                *
  *               Mathieu RUE (Frognico)   <matt_rue@yahoo.fr>               *
  *               Bernard CHAIX (Berni69)  <ber123456@free.fr>               *
  * --------------------------------------------                             *
  *  This program is free software; you can redistribute it and/or modify it *
  *  under the terms of the GNU General Public License as published by the   *
  *  Free Software Foundation; either version 2 of the License, or (at your  *
  *  option) any later version.                                              *
  \**************************************************************************/

//delevt 1,2
//Suppression des evenements crees par l'administrateur (eve_util_id=0)
if ($delevt) {
  switch ($delevt) {
    case 1 : $titrePage = trad("ADMIN_DELEVT_TITRE"); break;
    case 2 : $titrePage = trad("ADMIN_DELEVT_TITRE1"); break;
  }

  AffSousTitre("<IMG align=\"absmiddle\" hspace=\"5\" border=0 src=\"image/admin/vider.png\">".trad("ADMIN_SUP_EVE"),"<B>".sprintf(trad("ADMIN_ETAPE"), $delevt)."</B> - ".$titrePage);

  if ($delevt==1) {
    echo ("  <BR><TABLE align=\"center\" border=0 cellspacing=2 cellpadding=2 width=\"400\" bgcolor=\"red\">
    <TR><TD><FONT color=\"white\"><B>".trad("ADMIN_RQ_SAUVE_BASE")."</B></FONT></TD></TR>
  </TABLE><BR>
  <FORM method=\"post\" action=\"${NOM_PAGE}&delevt=2\" name=\"frmAdmEvt\" id=\"frmAdmEvt\">
    <TABLE width=\"100%\" border=0 cellspacing=0 cellpadding=0>
      <TR><TD align=\"center\" valign=\"middle\" height=\"30\"><INPUT type=\"button\" class=\"Bouton\" value=\"".trad("ADMIN_BT_SUPPRIMER")."\" onclick=\"javascript: if (confirm('".trad("ADMIN_DELEVT_CONF")."')) document.frmAdmEvt.submit();\"></TD></TR>
    </TABLE>
  </FORM>");
  }
  if ($delevt==2) {
    $DB_CX->DbQuery("DELETE FROM ${PREFIX_TABLE}evenement WHERE eve_util_id=0");
    if ($DB_CX->DbAffectedRows())
      echo "  <BR>&nbsp;&nbsp;<IMG border=0 src=\"image/actionok.gif\" alt=\"\" align=\"absmiddle\">".$DB_CX->DbAffectedRows().sprintf(trad("ADMIN_DEL_CONF_TBL"), "${PREFIX_TABLE}evenement")."<BR>&nbsp;\n";
  }
}
?>
