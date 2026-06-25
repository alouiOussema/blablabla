<h3>Tes annonces</h3>
<div class="bar3"></div>

<div class="prod_4">
<table>
{foreach from=$anounces item=anounce}
<tr>
<td><a href="editer_annonce_{$anounce.id}.html" onfocus="this.blur()"><strong>{$anounce.formateddatecreated}: </strong>{$anounce.description|truncate:50:"..."}</a></td><td>{if $anounce.is_expired}<a href="reactiver_{$anounce.id}.html">[Reactiver]</a>{/if}</td> <td><a href="effacerannonce_{$anounce.id}.html">[Effacer]</a></td>
</tr>
{/foreach}
</table>
</div>

