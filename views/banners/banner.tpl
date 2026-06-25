{if $banner->picture}
<a href="{$banner->url}" onfocus="this.blur();" title="Pub" style="float:left;">
	<img src="{$smarty.const.C_URL_THUMBS}/{$banner->picture}" alt="Pub" width="500" height="200" border="0" />
</a>
{/if}