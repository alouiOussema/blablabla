<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />

<title>Syntax</title>
<link href="css/style.css" rel="stylesheet" type="text/css" />
<link rel="stylesheet" href="css/menudef.css" type="text/css">
<script language="javascript" type="text/javascript" src="js/page.js"></script>
<script language="javascript"  type="text/javascript" src="js/drop_down.js"></script>
<script src="js/AC_RunActiveContent.js" type="text/javascript"></script>

<script src="js/scrollObj.js" type="text/javascript"></script>
<script src="js/glidescroll.js" type="text/javascript"></script>
<script src="js/scrollLayer.js" type="text/javascript"></script>

</head>

<body >

<!--PAGE-->
<div id="page">

<div id="menu_up">
{$topmenu}
</div>

<!--header-->
<div id="header">
<div id="logo"><a href="accueil.html" title="Syntax SHOPPING" onfocus="this.blur()"><img src="images/logo_syntax.gif" alt="Syntax SHOPPING" border="0" /></a></div>

<div id="menu_tabs">
{$mainmenu}
</div>

</div>
<!--end header-->

<div id="recherche">
{$fastsearch}
</div>

<!--CONTENT-->
<div id="content">

<!--left-->
<div id="left">
<div id="menu_flash">

<div style="position:absolute; margin-left:80px; width:15px; height:240px" >
<a href="javascript:;" onclick="dw_scrollObj.scrollBy('wn1',0,100); return false" onfocus="this.blur();" title="pr&eacute;c&eacute;dente"><img src="images/arrow_up.gif" border="0" alt="pr&eacute;c&eacute;dente" class="arrow" style="margin-top:5px;" /></a><a href="javascript:;" onclick="dw_scrollObj.scrollBy('wn1',0,-100); return false" onfocus="this.blur();" title="suivante"><img src="images/arrow_down.gif" border="0" alt="suivante" class="arrow" style="margin-top:212px;" /></a></div>

<div id="wn1">
<div id="lyr1">
{$marquepanel}
</div>
</div>

</div>
<h1>CATEGORIES</h1>
<div id="menu_left">
{$leftpanel}
</div>
</div>
<!--end left-->
<!--contt-->
<div id="contt">

{$content}
<div class="cleaner"></div>
</div>
<!--end contt-->
</div>
<!--END CONTENT-->


<div id="footer">

<div class="menu_down">

  {$pied_panel}</div>

</div>



</div>
<!--END PAGE-->

<script language="JavaScript" type="text/javascript">
	initScrollLayer('wn1', 'lyr1', 't1');
	initScrollLayer('wn2', 'lyr2', 't2');
</script>

</body>
</html>
