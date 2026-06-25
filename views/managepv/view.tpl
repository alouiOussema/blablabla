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
.label{
	color:{/literal}{$groupe->color}{literal};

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
<div class="icones"><!--<a href="{dispatcher->get_url op='managedevis'  action='sendDevisBymail' id=$devis->id}"><img src="images/icone_imprimer.gif" style="display:inline" align="middle" border="0"></img></a>&nbsp;&nbsp;--><a href="{dispatcher->get_url op='managepv'  action='add_pv' id=$pv->id}" target="_blank"><img src="images/edit.gif" style="display:inline" align="middle" border="0"></img></a>&nbsp;&nbsp;<a href="{dispatcher->get_url op='managepv'  action='pv_pdf' id=$pv->id}" target="_blank"><img src="images/icone_pdf.gif" style="display:inline" align="middle" border="0"></img></a>&nbsp;&nbsp;<a href="{dispatcher->get_url op='managepv'  action='sendmail' id=$pv->id}" target="_blank"><img src="images/adp_email.png" style="display:inline" align="middle" border="0"></img></a></div>
<br />
<br />
<br />
<center>
<div id="tanitoss"  style="width: 85%;" >
<center><table width="100%" style="border: 1px solid #000000; vertical-align: bottom; font-family: Arial,sans-serif; font-size: 8.5pt; border-collapse: collapse;"><tr>
<td width="32%"  style="border: 1px solid #000000; border-collapse: collapse;padding-top:10px; vertical-align: top;"align="center"><img src="images/groupes_logos/{$groupe->logo}" /></td><td width="48%" style="border: 1px solid #000000; border-collapse: collapse;font-size:15px;padding-top:10px" align="center"> 
<b>Proc&eacute;s Verbal du Rendez-vous<br>{$pv->raison_sociale}<br></b>
{if $rendezvou->file5}
<img src="images/groupes_logos/{$rendezvou->file5}" style="width:200px;" />
{/if}
</td><td width="20%" style="text-align:center;margin-top:5px;color:black;border: 1px solid #000000; border-collapse: collapse;padding-top:10px; vertical-align: top;"><b>Redig&eacute; le</b><br>{$pv->date_update}<br>
</td></tr>
<tr>
</tr><tr>

</tr>
</table><br />
<table  style="float:left;margin:0px"><tr ><td style="text-align:left" >
<b>R&eacute;dacteur: </b></td><td>{$pv->redacteur}</td></tr>
<tr><td style="text-align:left"><b>Date du rendez-vous: </b></td><td>{$date}</td></tr>
</table>
<br />
<br />
<h2 style="color:{$groupe->color};text-align:center;padding-top:25px;text-align:center;font-size:20px">{$pv->title}</h2><br />
<br><br>
<div style="text-align:left;border:1px solid gray;padding:5px">
<b>Pr&eacute;sents:</b><br><br>
<b class="label">{$groupe->name}: </b>
<br>
{foreach from=$presents1 key=k item=item}
<span>{$item.nomprenom}: {$item.fonction}</span><br>
{/foreach}
<b class="label">{$pv->raison_sociale}: </b><br>
{foreach from=$presents2 key=k item=item}
<span>{$item.nomprenom}: {$item.fonction}</span><br>
{/foreach}
</div>

<hr />
<div style="text-align:left;border:1px solid gray;padding:5px">{$pv->description}</div>
</center>
<!--<div class="foot">Tanit Online Services SARL Adresse:01,R&eacute;sidence EL Habib EL Mourouj 5, 2074<br />    E-mail:contact@tanitoss.com t&eacute;l:79.493.684 <br />
MF:973157/GAM000</div>-->
</div>