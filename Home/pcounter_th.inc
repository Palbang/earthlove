<?
function counter()
{
global $Count, $ser;

$DataFile = "./Counter/pcounter.data";

if (file_exists ($DataFile))
{
        $fp = fopen ($DataFile, 'r');
        $buffer = fread( $fp, filesize( $DataFile ) );
        fclose( $fp );
        $Count = intval($buffer);
}
else
{       $Count = 0;
}

$Count = $Count + 1;
$fp = fopen ($DataFile, 'w');
fwrite ($fp,  $Count);
fclose ($fp);

$last2 = $Count - (int)($Count/100) * 100;
$last1 = $Count - (int)($Count/10) * 10;
if ($last1 == 1 && $last2 != 11) {$ser = 'st';}
elseif ($last1 == 2 && $last2 != 12) {$ser = 'nd';}
elseif ($last1 == 3 && $last2 != 13) {$ser = 'rd';}
else {$ser = 'th';}
}
?>