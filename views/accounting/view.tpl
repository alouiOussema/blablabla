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
<div style="float:left">
<form name="recherche2" action="" method="post">
 <input type="hidden" name="op" value="managefactures" />
 <input type="hidden" name="action" value="view" />
  <input type="hidden" name="id" value="{$devis->id}" />
<label for="subtitle" class="mandatory">Changer statut</label>
    
        <select id="statut" name="statut" onchange="this.form.submit()" >	 
     {foreach from=$statuss item=status}
	  <option value="{$status.id}" {if $status.id==$devis->statut} selected="selected"{/if}>{$status.status}</option>
    {/foreach}
      </select>
	  </form>
	  </div>
<div class="icones"><!--<a href="{dispatcher->get_url op='managedevis'  action='sendDevisBymail' id=$devis->id}"><img src="images/icone_imprimer.gif" style="display:inline" align="middle" border="0"></img></a>&nbsp;&nbsp;--><a href="{dispatcher->get_url op='managefactures'  action='add_devis' id=$devis->id}" target="_blank"><img src="images/edit.gif" style="display:inline" align="middle" border="0"></img></a>&nbsp;&nbsp;<a href="{dispatcher->get_url op='managefactures'  action='devis_pdf' id=$devis->id}" target="_blank"><img src="images/icone_pdf.gif" style="display:inline" align="middle" border="0"></img></a>&nbsp;&nbsp;<a href="{dispatcher->get_url op='managefactures'  action='sendmail' id=$devis->id}" target="_blank"><img src="images/adp_email.png" style="display:inline" align="middle" border="0"></img></a>
</div>
<br />
<br />
<br />
<center>
<div id="tanitoss"  style="width: 85%;" >
<center><table width="100%"><tr>
<td><img src="images/groupes_logos/logo-tanitoss.png" /></td><td></td><td style="float:right"><b>Tanit online Services SARL</b><br>
<b>Adresse:</b>01,R&eacute;sidence ELHabib, Mourouj 5 Ben Arous, 2074<br>
<b>Email:</b>contact@tanitoss.com<br>
<b>Matricule Fiscale:</b>973157/GAM000<br>
</td></tr>
<tr>
</tr><tr>
<td></td><td ><center><h1 style="color:{$groupe->color}"> Facture {$devis->ref}</h1></center></td><td></td>
</tr>
</table>
<br />
<br />
<table id="prod" class="design_tab"  width="100%">
<tr><td style="text-align:left;border:none"><b>CLIENT:</b>{$devis->raison_sociale}</td></tr>
{if $devis->adresse!=''}
<tr><td style="text-align:left;border:none"><b>Adresse:</b>{$devis->adresse}</td></tr>
{/if}
{if $devis->mf!=''}
<tr><td style="text-align:left;border:none"><b>MF:</b> {$devis->mf}</td></tr>
	{/if}

{if $devis->bon_commande!=''}
<tr><td style="text-align:left;border:none"><b>BDC:</b> {$devis->bon_commande}</td></tr>
	{/if}
{if $devis->date_facturation!='' && $devis->date_facturation!='00/00/0000' }
<tr><td style="text-align:right;border:none">DATE:{$devis->date_facturation}</td></tr>
	{/if}	
	
</table>
<br />

<table id="prod" class="design_tab"  width="100%">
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

  


  <tr><td>{$item.nom_prd}<br />{$item.commentaire}</td><td>{$item.qte}</td><td>{$item.prix_unit}</td>{if $count > 0} <td> {if $item.type_remise eq 1} {$item.remise} TND {else} {$item.remise|string_format:"%d"} %{/if}</td> {/if}<td>{$item.prix_ht}</td></tr>

{/foreach}
<tr><td {if $count > 0} colspan="2"{/if}  ></td><th colspan="2" class="total">Total HT(TND)</th><td>{$devis->tht_ss_remise}</td></tr>

{if $devis->remise>0}
<tr><td {if $count > 0} colspan="2"{/if}  ></td><th colspan="2" class="total">Remise</th><td>{if $devis->type_remise eq 1} {$devis->remise} TND {else} {$devis->remise|string_format:"%d"} %{/if}</td></tr>
<tr><td {if $count > 0} colspan="2"{/if}  ></td><th colspan="2" class="total">Total HT(TND)<br />avec remise</th><td>{$devis->tht}</td></tr>
{/if}
<tr><td {if $count > 0} colspan="2"{/if}  ></td><th colspan="2" class="total">TVA({if $tva->tva==''}0{else}{$tva->tva}{/if}%)</th><td>{$devis->tva_val}</td></tr>
<tr><td {if $count > 0} colspan="2"{/if}  ></td><th colspan="2" class="total">Timbre fiscale</th><td>0.600</td></tr>
<tr><td {if $count > 0} colspan="2"{/if}  ></td><th colspan="2" class="total">Total TTC(TND)</th><td>{$devis->ttc}</td></tr>
<br /><br />
</table>
{/if}
<div style="text-align:left;margin-top:40px;">La pr&eacute;sente facture est arr&ecirc;t&eacute;e &agrave; la somme de 
{$devis->montant_en_lettres}<br><br><b>Relev&eacute;  d'identit&eacute; bancaire:</b><br><br>
<b>Nom :</b> Tanit Online Services<br>
<b>Domiciliation:</b> Amen Bank El mourouj 4 Tunisie<br>
<b>RIB: </b>07 077 0 135 101 100010 45<br>
<b>IBAN: </b>TN 59 0707 7013 5101 1000 1045<br>
<b>Code BIC:</b> CFCTTNTT</div>';
</center>
<!--<div class="foot">Tanit Online Services SARL Adresse:01,R&eacute;sidence EL Habib EL Mourouj 5, 2074<br />    E-mail:contact@tanitoss.com t&eacute;l:79.493.684 <br />
MF:973157/GAM000</div>-->
</div>