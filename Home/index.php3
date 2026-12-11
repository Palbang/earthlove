<HTML><HEAD>
<TITLE>My Home!!</TITLE>

<meta http-equiv="REFRESH" content="20; url=mainmn.html">
<META NAME="keywords" CONTENT="환경미생물학" CONTENT="미생물생태학" CONTENT="수질오염" CONTENT="생물"  CONTENT="미생물" content="environmental micirobiolgy">
</HEAD><BODY  bgcolor="#6bc69c" >
<center>
<table width=640 border=4 cellpadding=0 cellspacing=3>
<Tr>
<td align=middle valign=middle> <font color=5555ff face="times new roman" size=7>
<b><i>Welcome to Kwag's Island</i></b></font></div></td>
</tr></table>
<p>

<?php   //COUNTER.PHP3 

function counter()
{ 
global $Count, $ser;

$DataFile = "./Counter/counter.data";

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

counter();

echo (" <table width='220' cellsapcin=5 cellpadding=5 border=2 bgcolor=black><td>
<center>
<font size=2 color=cyan>You are a&nbsp;
<font color=yellow><b> $Count</b></font>'$ser&nbsp;Visitor.
</center>
</td></table>
");
?>

<p>

<table width=660 border=4 cellspacing=3><td>
<center>
<a href="mainmn.html">
<img src="index.jpg" border="0">
</a>
</table>
</BODY></HTML>

