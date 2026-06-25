<script type="text/javascript">

{$dateselectorjs}

</script>

<div>
  <div id="maincontainer">    <div id="content">
    <h1 class="bid_1110 icon">&nbsp;</h1>

    <div id="content1">
 
     <fieldset class="long">
    <center> <label for="title" class="mandatory">Fiche du rendez-vous </label></center><br></br>
        <center> <label for="title" class="mandatory">(REF:{$rendezvous->id}) </label></center><br></br><br></br>
    <label for="title" class="mandatory">Nom de la société: </label>{$rendezvous->identite}<br>
    <label for="title" class="mandatory">Nom de la responsable: </label>{$rendezvous->name_respensable}<br>
    <label for="title" class="mandatory">Téléphone: </label>{$rendezvous->telephone}<br>
    <label for="title" class="mandatory">Email: </label>{$rendezvous->mail}<br>
    <label for="title" class="mandatory">Prix: </label>{$rendezvous->prix}<br>
    <label for="title" class="mandatory">But de la visite: </label>{$rendezvous->but_visit}<br>
    <label for="title" class="mandatory">Horaire: </label>{$rendezvous->horaire}<br>
    <label for="title" class="mandatory">Date: </label>{$rendezvous->dateadded}<br>
    <label for="title" class="mandatory">Status: </label>{$rendezvous->status}<br>
     <label for="title" class="mandatory">Commentaires: </label><br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;{foreach from=$comment key=key item=rdvcommentairemaps}
 <b>{$rdvcommentairemaps.dateadded} :  {$rdvcommentairemaps.user}</b> <br>{$rdvcommentairemaps.commentaire  }<br>

<br></br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
{/foreach}<br>
<br></br>
<form method="post" enctype="multipart/form-data"  id="f1" name="f1">
<input id="bout" value="Imprimer" onclick="document.f1.bout.visibility='hidden'; window.print()" type="button"><input value="Retour" onclick="window.location='{dispatcher->get_url action='listrend' id='idrdv'}'" type="button">
<form>
   </fieldset>
    </div>
    
    