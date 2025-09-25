{if $return && $return eq "yes"}'{/if}<select name="{$name}" id="{$name}" {if $id}id="{$id}"{/if} {if $class}class="{$class}"{/if}  {if $extra} {$extra} {/if} ><option value="0">--Select--</option>{foreach from=$var item=v1}
{if $unType ne $v1.unitType}
<optgroup label="{$v1.unitType}">

{foreach from=$var item=v}{if $v.id gt 0 && $v1.unitType eq $v.unitType}
<option value="{$v.id}"  {if $index && $v.id eq $index} selected="selected"{/if}>{if $return && $return eq "yes"}{$v.$field|replace:"'":"\'"}{else}{$v.$field}{/if}</option>
{/if}{/foreach}
</optgroup>
{assign var="unType" value=$v1.unitType}
{/if}
{/foreach}
</select>{if $return && $return eq "yes"}';{/if}

