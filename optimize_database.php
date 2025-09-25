<?php
function optimizeDatabase($host, $user, $pass, $dbase)
{

	$mysqli = new mysqli($host, $user, $pass, $dbase);
 
	if (mysqli_connect_errno())
	{
		printf("Connect failed: %s\n", mysqli_connect_error());
		exit();
	}
 
	if ($result = $mysqli->query('select  ENGINE, TABLE_NAME as name,Round( DATA_LENGTH/1024/1024) as data_length , round(INDEX_LENGTH/1024/1024) as index_length, round(DATA_FREE/ 1024/1024) as data_free from information_schema.tables  where  DATA_FREE > 0'))
	{
		print 'Optimizing Database: ' . $dbase . "\n";
		while ($row = $result->fetch_object())
		{
		    if($_GET['link'])
			{
			  printf("<br/> Optimizing Table : %-25s<br/>", $row->name);	
			}
			else
			{
			printf("%-25s %8d %8d\n", $row->name,
				$row->data_free, $row->data_length);
			}
			$mysqli->query('REPAIR TABLE ' . $row->name);
			$mysqli->query('OPTIMIZE TABLE ' . $row->name);
		}
 
		$result->close();
	}
	
	// Kill all the process list which are pending more than 200s
	if ($result = $mysqli->query("SHOW FULL PROCESSLIST"))
	{
	   while ($row = $result->fetch_object())
		{
		  echo $process_id=$row->Id;
		  if ($row->Time > 200 ) {
			$mysqli->query('KILL '.$process_id);
		  }
		}
	}
	$mysqli->close();
}

optimizeDatabase('localhost', 'root', 'oms', 'oms');
if($_GET['link'])
{
   echo "Please wait while we redirect to {$_GET['link']}<br/>"; 
   echo "<script type='text/javascript'>setTimeout(function(){window.location='{$_GET['link']}'},3000);</script>";
}
?>
