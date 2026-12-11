<?php	//COUNTER.PHP3 

$DataFile = "counter.data";

if (file_exists ($DataFile))
{
	$fp = fopen ($DataFile, 'r');
	$buffer = fread( $fp, filesize( $DataFile ) );
	fclose( $fp );
	$Count = intval($buffer);
}
else
{	$Count = 0;
}

$Count = $Count + 1;

$fp = fopen ($DataFile, 'w');
fwrite ($fp,  $Count);
fclose ($fp);

echo "$Count";

?> 
