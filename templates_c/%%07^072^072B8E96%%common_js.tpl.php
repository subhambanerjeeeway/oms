<?php /* Smarty version 2.6.18, created on 2016-06-06 16:02:10
         compiled from js/common_js.tpl */ ?>
<?php echo '
<script language="javascript">
function validatePosInt(str)
   {
      var s = document.getElementById(str).value;
      switch(isPositiveInteger(s))
      {
         case true:
            return 1;
            break;
         case false:
            return 0;
            break;
      }
   }

   function isPositiveInteger (s)
   {   var secondArg = false;

       if (isPositiveInteger.arguments.length > 1)
          secondArg = isPositiveInteger.arguments[1];

       // The next line is a bit byzantine.  What it means is:
       // a) s must be a signed integer, AND
       // b) one of the following must be true:
       //    i)  s is empty and we are supposed to return true for
       //        empty strings
       //    ii) this is a positive, not negative, number

       return (isSignedInteger(s, secondArg)
          && ( (isEmpty(s) && secondArg)  || (parseInt (s) > 0) ) );
   }
 function isSignedInteger (s)

   {   if (isEmpty(s))
      if (isSignedInteger.arguments.length == 1) return false;
      else return (isSignedInteger.arguments[1] == true);

      else {
         var startPos = 0;
         var secondArg = false;

         if (isSignedInteger.arguments.length > 1)
            secondArg = isSignedInteger.arguments[1];

         // skip leading + or -
         if ( (s.charAt(0) == "-") || (s.charAt(0) == "+") )
            startPos = 1;
         return (isInteger(s.substring(startPos, s.length), secondArg))
      }
   }
 function isInteger (s)
   {
      var i;

      if (isEmpty(s))
      if (isInteger.arguments.length == 1) return 0;
      else return (isInteger.arguments[1] == true);

      for (i = 0; i < s.length; i++)
      {
         var c = s.charAt(i);

         if (!isDigit(c)) return false;
      }

      return true;
   }

   function isEmpty(s)
   {
      return ((s == null) || (s.length == 0))
   }

   function isDigit (c)
   {
      return ((c >= "0") && (c <= "9"))
   }
  function check_float(e,field)
    {
     count=0;
     field1=field;
     if (!(((e.keyCode>=48)&&(e.keyCode<=57)) || ((e.keyCode>=96)&&(e.keyCode<=105)) ||(e.keyCode==46)||(e.keyCode==110)||(e.keyCode==190)))
     {
        document.getElementById(field).value=""; 
        alert("Only Digits Are Allowed!");
        
       e.keyCode=0;                   
     }   
      field=document.getElementById(field).value;
     if (e.keyCode==46 ||e.keyCode==110 || e.keyCode==190)
     {
       
        nChar = field.length;
        for(i=0;i<nChar;i++)
		      if(field[i]==".")
		        count++;
     
        if(count>1)
        {
            alert("More then one decimal point not allowed");
            document.getElementById(field1).value=""; 
            e.keyCode=0;
        }                        
     }
    } 
</script>
'; ?>