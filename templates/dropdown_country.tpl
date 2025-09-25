{if $return && $return eq "yes"}'{/if}<select name="{$name}" id="{$id}" {$extra}>
<option value="">--Select--</option>
<option value="USA"  {if $index eq "USA"} selected="selected"{/if}>United States</option>
<option value="FRA"  {if $index eq "FRA"} selected="selected"{/if}>France</option>
</select>{if $return && $return eq "yes"}';{/if}

