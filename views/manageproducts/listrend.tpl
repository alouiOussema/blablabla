 {$dateselectorjs}
<h1>Suivi Clients</h1>
<hr />
<div align="center">
  <form action="" method="post" name="recherche" id="recherche">
    <input type="hidden" name="action" value="listrend" />
    <table cellpadding="2" cellspacing="4" width="100%">
      <tr>
        <td><strong>Recherche</strong> </td>
        <td> Réf
          <input type="text" name="ref"  value="" onkeyup="numerique()"/>
        </td>
        <td> Date
          {$date} </td>
        <td> Client
          <input type="text" name="client" />
        </td>
        <td><input name="submit" type="submit" value="   OK   " />
        </td>
      </tr>
    </table>
  </form>
</div>
<form method="post"  id="valider" name="valider">
  <input type="hidden" name="action2" value="" />
  {$list}
</form>
