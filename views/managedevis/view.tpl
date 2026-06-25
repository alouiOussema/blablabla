<style type="text/css">
<style type="text/css">
{literal}

th {
    background-color:{/literal}{$groupe->color}{literal};
    color: white;
	height:25px;
	
	//
}

#prod td{
	border: 1px solid ;

}
#tanitoss{
	padding-left:30px;
	padding-right:30px;

}
#tanitoss img{
	width:230px;
	 height=74px;

}
.design_tab{
border: 0px solid {/literal}{$groupe->color}{literal};
border-spacing: 0px 0px;
border-bottom:none; empty-cells: hide;	
}
#prod .total{
	border-bottom: 1px solid #fff;text-align:left;

}
.foot{
	width:95%;position: absolute;
	 background-color: {/literal}{$groupe->color}{literal};
	color: white;
	font-size:14px;
	min-height:70px;
	text-align:center;
	margin-bottom: 0px;
bottom: 0px;
	//bottom: -250px;
	padding-top: 10px;
}
.icones{
	float:right;
	margin-right:300px;
	background-color:#e5e5e5;;    
	height: 26px;
	text-align:center;
	width: 86px;
	}
/*#footer{
	display:none;}*/
{/literal}
</style>
<a style="float:left" href="{dispatcher->get_url op='managesettings'  action='view' id=$devis->prospect_id}"> &laquo;Retour fiche prospect</a>
<div class="icones"><a href="{dispatcher->get_url op='managedevis'  action='add_devis' id=$devis->id}" target="_blank"><img src="images/edit.gif" style="display:inline" align="middle" border="0"></img></a>&nbsp;&nbsp;<a href="{dispatcher->get_url op='managefactures'  action='fromDevisToFacture' id=$devis->id}"><img src="images/icone_invoice.png" style="display:inline" align="middle" border="0"></img></a>&nbsp;&nbsp;<a href="{dispatcher->get_url op='managedevis'  action='devis_pdf' id=$devis->id}" target="_blank"><img src="images/icone_pdf.gif" style="display:inline" align="middle" border="0"></img></a>&nbsp;&nbsp;<a href="{dispatcher->get_url op='managedevis'  action='sendmail' id=$devis->id}" target="_blank"><img src="images/adp_email.png" style="display:inline" align="middle" border="0"></img></a></div>
<br />
<br />
<br />
<center>
<div id="tanitoss"  style="width: 85%;" >
<center><table width="100%"><tr>
<td><img src="images/groupes_logos/{$groupe->logo}" /></td><td></td><td style="float:right"><b>Tanit online Services SARL</b><br>
<b>Adresse:</b>01,R&eacute;sidence ELHabib, Mourouj 5 Ben Arous, 2074<br>
<b>Email:</b>contact@tanitoss.com<br>
<b>Matricule Fiscale:</b>973157/GAM000<br>
</td></tr>
<tr>
</tr><tr>
<td></td><td ><center><h1 style="color:{$groupe->color}"> Devis N&deg;{$devis->ref}</h1></center></td><td></td>
</tr>
</table>
<br />
<br />
<table id="prod" class="design_tab"  width="100%">
<tr><td style="text-align:left;border:none"><b>CLIENT:</b><br>
Nom de l'entreprise: <b>{$devis->raison_sociale}</b></td></tr>
<br />
  <tr>

    <th width="70%">D&eacute;signation</th>
    <th>Quantit&eacute;</th>
    <th>PU</th>
     <th>Remise</th>
     {if $count > 0}
     <th>Montant HT(TND)</th>
     {/if}
  </tr>
{if $rows}
{foreach from=$rows item=item}

  


  <tr><td><b>{$item.nom_prd}</b><br />{$item.commentaire}</td><td>{$item.qte}</td><td>{$item.prix_unit}</td>{if $count > 0} <td> {if $item.type_remise eq 1} {$item.remise} TND {else} {$item.remise|string_format:"%d"} %{/if}</td> {/if}<td>{$item.prix_ht}</td></tr>

{/foreach}
<tr><td {if $count > 0} colspan="2"{/if}  ></td><th colspan="2" class="total">Total HT(TND)</th><td>{$devis->tht_ss_remise}</td></tr>

{if $devis->remise>0}
<tr><td {if $count > 0} colspan="2"{/if}  ></td><th colspan="2" class="total">Remise</th><td>{if $devis->type_remise eq 1} {$devis->remise} TND {else} {$devis->remise|string_format:"%d"} %{/if}</td></tr>
<tr><td {if $count > 0} colspan="2"{/if}  ></td><th colspan="2" class="total">Total HT(TND)<br />avec remise</th><td>{$devis->tht}</td></tr>
{/if}
<br /><br />
</table>
{/if}
</center>
<!--<div class="foot">Tanit Online Services SARL Adresse:01,R&eacute;sidence EL Habib EL Mourouj 5, 2074<br />    E-mail:contact@tanitoss.com t&eacute;l:79.493.684 <br />
MF:973157/GAM000</div>-->
</div>