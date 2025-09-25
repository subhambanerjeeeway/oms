{config_load file='config1.conf.txt'}
<link href="{$smarty.config.css_path}/main.css" rel="stylesheet" type="text/css" />
<link href="{$smarty.config.js_calender}/css/xc2_default.css" rel="stylesheet" type="text/css" />
<link href="{$smarty.config.js_tabmenu_path}/tabcontent.css" type="text/css" rel="stylesheet" />
<table class="calendar" border="0" cellpadding="1" cellspacing="1" bgcolor="#b8e1ff">
  <tr>
    <th class="month" colspan="7">
      {$month_name}&nbsp;{$year}
    </th>
  </tr>
  <tr>
    <td class="prev-month" colspan="3">
      <a href="{$prev_month_end|date_format:$url_format}">
        {$prev_month_abbrev}
      </a>
    </td>
    <td></td>
    <td class="next-month" colspan="3" align="right">
      <a href="{$next_month_begin|date_format:$url_format}">
        {$next_month_abbrev}
      </a>
    </td>
  </tr>
  <tr>
  {section name="day_of_week" loop=$day_of_week_abbrevs}
    <th class="day-of-week">{$day_of_week_abbrevs[day_of_week]}</th>
  {/section}
  </tr>
  {section name="row" loop=$calendar}
    <tr>
      {section name="col" loop=$calendar[row]}
        {assign var="date" value=$calendar[row][col]}
     {section name="block" loop=$blocked_date}
        {if $date|date_format == $blocked_date[block]|date_format}
        {assign var="taken" value=$calendar[row][col]}
      {/if}
     {/section}
      
            {if $date == $selected_date}
              <td class="selected-day">{$date|date_format:"%e"}</td>

            {elseif $date|date_format:"%m" == $month}
              <td class="event_cal_TD">
             {if $date == $taken}
              {$taken|date_format}
             {else}
               <a href="#" onclick="window.open ('{$smarty.config.pop_up}/batch_pop.php{$date|date_format:$url_format}&window_type=1','mywindow','menubar=1,resizable=1,width=500,height=300,scrollbars=1,top=200,left=200');">
                 {$date|date_format:"%d"}
               </a>
             {/if}
              </td>
            {else}
              <td class="day"></td>
            {/if}
      {/section}
    </tr>
  {/section}
  <tr>
    <td class="today" colspan="7">
      {if $today_url != ""}
        <a href="{$today_url}">Today</a>
      {else}
        Today
      {/if}
    </td>
  </tr>
</table>