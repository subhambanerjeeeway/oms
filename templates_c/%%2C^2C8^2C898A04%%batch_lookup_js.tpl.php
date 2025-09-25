<?php /* Smarty version 2.6.18, created on 2016-06-23 13:08:37
         compiled from js/batch_lookup_js.tpl */ ?>
<?php echo '
<script src="../templates/js/jquery.min.js" type="text/javascript" ></script>
<script language="javascript">
function test(txt)
{

if(txt != undefined && txt == "clearall")
{
  $(\'#plan_bat_code\').val("");
  $("#plan_ite_code").val("");
  $("#plan_bat_stat").val("");
}

  bodyContent = $.ajax({
      url: "batch_lookup.php?action=search",
      beforeSend : function(){
         $("#batch_list").hide();
         $("#loading").show();
      },
      global: false,
      type: "POST",
      data: ({plan_bat_code : $(\'#plan_bat_code\').val(),plan_ite_code : $("#plan_ite_code").val(),plan_bat_stat : $("#plan_bat_stat").val()}),
      dataType: "html",
      async:false,
      success: function(msg){
         $("#batch_list").html(msg);
         $("#batch_list").show();
         $("#loading").hide();
         $(\'#plan_bat_code\').val("");
         $("#plan_ite_code").val("");
      }
   }
  ).responseText;
}
</script>
'; ?>
