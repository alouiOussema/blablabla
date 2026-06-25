<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Administration</title>
<link href="css/admin_style_on.css" rel="stylesheet" type="text/css" />

<link rel="stylesheet" type="text/css" href="css/ColorPicker.css" />
<link rel="stylesheet" href="css/tooltips.css" type="text/css" media="screen">
<script type="text/javascript" src="js/CP_Class.js"></script>
<script src="js/functions.js" type="text/javascript"></script>
<script src="js/prototype.js" type="text/javascript"></script>
<script src="js/scriptaculous/scriptaculous.js" type="text/javascript"></script>

<script type="text/javascript" src="js/main.js"></script>
<script type="text/javascript" src="js/behaviour.js"></script>
<script type="text/javascript" src="js/1210.js"></script>




{literal}
<script>
function showsm(sm)
{
	var allmenus = new Array({/literal}{foreach from=$menu key=key item=item}'sm{$key}'{if $key neq count($menu)-1},{/if}{/foreach}{literal});
	for(var i =0; i < allmenus.length; i++) {
		if (allmenus[i] != sm) {
			document.getElementById(allmenus[i]).style.display='none';
		} else {
			document.getElementById(allmenus[i]).style.display='';
		}
	}
}

{/literal}
</script>
</head>
<body onload="correctPNG()">
<table cellpadding="0" cellspacing="0" border="0" id="main" width="80%">
		<tr id="user_area" >
			<!--User Area-->
			<td  height="91" valign="top">
				<img src="logo.png" width="203"/>
				<div class="position">
					<div id="userico"></div>
					<div class="user"></div>
				</div>			
			</td>
			<td id="header" height="91" valign="top">&nbsp;</td>
		</tr>
		<tr>
			<td colspan="2"  height="20">&nbsp;
			
			</td>
			
		</tr>
	

		<tr>
		
			<td id="sidebar"  width="500" height="100%" align="center">
				
					
				<ul style="padding: 0px; margin: 0px; margin-left: 15px;height:200px;">
		
		<li style=" text-align:left"><a href="client"  style="color:#FFFFFF">Espace clients </a></li>
	
	</ul>
			</td>
			<td id="sidebar"  width="500" height="100%" align="center">
				
					
				<ul style="padding: 0px; margin: 0px; margin-left: 15px">
		
		<li style=" text-align:left"><a href="commercial"  style="color:#FFFFFF">Espace commercial </a></li>
	
	</ul>
			</td>
		
			<td id="sidebar"  width="500" height="100%" align="center">
				
					
				<ul style="padding: 0px; margin: 0px; margin-left: 15px">
		
		<li style=" text-align:left"><a href="uniteproduction"  style="color:#FFFFFF">Unité de production</a></li>
	<li style=" text-align:left"><a href="chef"  style="color:#FFFFFF">Chef des projets</a></li>
	</ul>
			</td>
		</tr>
			

			
		
</table>



<table width="100%"  border="0">
  <tr>
    <td align="center"><div id="footer"></div>
</td>
  </tr>
   <tr>
    <td align="center">copyright ® 2009 Tanitjobs
</td>
  </tr>
 </table>
<p>&nbsp;</p>
</body>
</html>