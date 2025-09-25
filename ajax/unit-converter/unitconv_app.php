<?php

 
require_once("UnitConvertor.php");
 
 class TP_Converter extends UnitConvertor {
	function TP_Converter($lang = "en")
	{
		if ($lang != 'en' ) {
			$dec_point = '.'; $thousand_sep = "'";
		} else {
			$dec_point = ','; $thousand_sep = "'";
		}
		
		$this->UnitConvertor($dec_point , $thousand_sep );

	} // end func UnitConvertor

	function find_base_unit($from,$to) {
		while (list($skey,$sval) = each($this->bases)) {
				if ($skey == $from || $to == $skey || in_array($to,$sval) || in_array($from,$sval)) {
					return $skey;				
				}
		}
		return false;		
	}

	function getTable($value, $from_unit, $to_unit, $precision) {
	
		if ($base_unit = $this->find_base_unit($from_unit,$to_unit)) {
		
			// A baseunit was found now lets convert from -> $base_unit 
			
				$cell ['value'] = $this->convert($value, $from_unit, $base_unit, $precision)." ".$base_unit;	
				$cell ['class']	= ($base_unit == $from_unit || $base_unit == $to_unit) ? "framedred": "";
				$cells[] = $cell;
			// We now have the base unit and value now lets produce the table;
			while (list($key,$val) = each($this->bases[$base_unit])) {
				$cell ['value'] = $this->convert($value, $from_unit, $val, $precision)." ".$val;	
				$cell ['class']	= ($val == $from_unit || $val == $to_unit) ? "framedred": "";
				$cells[] = $cell;
			}

			$cc = count($cells);
			$string = "<table class=\"framed grayish\" border=\"1\" cellpadding=\"5\" width=\"80%\" align=\"center\"><tr>";
			$string .= "<td rowspan=\"$cc\" align=\"center\">$value $from_unit</td>";
			$i=0;
			foreach ($cells as $cell) {
				if ($i==0) {
					$string .= "<td class=\"".$cell['class']."\">".$cell['value']."</td>";
					$i++;
				} else {
					$string .= "</tr><tr><td class=\"".$cell['class']."\">".$cell['value']."</td>";
				}
			}
			$string .= "</tr></table>";
			return $string;
		}		
		
	}
}



$conv = new TP_Converter("de");


$conversions = array(
	'Temperature'=>array('base' =>'Celsius',
						 'conv'=>array(
											'Fahrenheit'=>array('ratio'=>1.8, 'offset'=>32),
											'Kelvin'=>array('ratio'=>1, 'offset'=>273),
											'Reaumur'=>0.8
										)
						),
	'Weight'	=>array('base' =>'kg',
						'conv'=>array(
											'g'=>1000,
											'mg'=>1000000,
											'oz'=>35.274,
											'lb'=>2.2046
									 )
						),
	'Distance'	=>array('base' =>'km',
						'conv'=>array(
											'm'=>1000,
											'dm'=>10000,
											'cm'=>100000,
											'mm'=>1000000,
									 		'mile'=>0.62137,
									 		'inch(es)'=>39370
										)
						),
	   'Volume'	    =>array('base' =>'ml',
						'conv'=>array(
											'cc'=>pow(10,6),
											'litre'=>1000,
									 		'gallon'=>264.172
											
										)
						),
	   'Basic'		=>array('base' =>'unit',
						'conv'=>array(
											'dozen'=>12
										)
						)
	/*'Speed'		=>array('base' =>'kmph',
						'conv'=>array(
											'mps'=>1/3.6,
											'milesph'=>0.62137,
											'kn'=>0.53996
										)
						)*/
);


while (list($key,$val) = each($conversions)) {
	$conv->addConversion($val['base'], $val['conv']);
	$list[$key][] =$val['base'];
	while (list($ukey,$uval) = each($val['conv'])) {
		$list[$key][] = $ukey;
	}
}

$options='';
reset($list); 
while(list($key,$val) = each($list)) {
	$options .=  "\n\t<optgroup label=\"$key\">";
	while(list($ukey,$uval) = each($val)) {
		$options .=  "\n\t\t<option value=\"$uval\">$uval</option>";
	}
	$options .= "\n\t</optgroup>";
}


    $_REQUEST['value'] = $_REQUEST['value'] + 0;


	print "<br>";
	print "<p> Direct Conversion : ". $_REQUEST['value'] . " " .$_REQUEST['from_unit']. " = ".$conv->convert($_REQUEST['value'], $_REQUEST['from_unit'], $_REQUEST['to_unit'], 5). " ".$_REQUEST['to_unit']."</p>";
	

?>



<?php
$str = ob_get_clean();
echo $str."^unit_convert";	
?>