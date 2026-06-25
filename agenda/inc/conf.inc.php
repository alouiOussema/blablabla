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

// ----------------------------------------------------------------------------
// Parametres de l'application
// ----------------------------------------------------------------------------
  $APPLI_VERSION = "5.01";
  $APPLI_LANGUE  = "fr"; // Langue par defaut de Phenix pour la page d'identification notamment

// ----------------------------------------------------------------------------
// Connexion a la base
// ----------------------------------------------------------------------------
  $cfgHote       = "localhost"; // Serveur MySQL
  $cfgUser       = "tanitoss_sales"; // Utilisateur
  $cfgPass       = "sales123"; // Mot de passe
  $cfgBase       = "tanitoss_salesintranet"; // Nom de la base
  $PREFIX_TABLE  = "px_"; // Permet de prefixer le nom des tables dans votre base de donnees
  $CHEMIN_ABSOLU = true;
  if ($_GET['msg']!="6") {
    // Selon votre version de PHP, il vous faudra peut-etre indiquer ici le chemin absolu
    include("/home/customer/www/sales.tanitoss.com/public_html/agenda/inc/db_class.inc.php");
  }

  define("_CONF_INC_LOADED",true);
?>