<?
// Show.php

$code = "pub_anounce";


        $sock = mysql_connect("localhost","root","wkfy");
        if (!$sock) {
                echo("Unable to connect to SQL server");
		exit;
        }

        $status = mysql_select_db("hello",$sock);
        if (!$status) {
                echo("Unable to select database");
		exit;
        }

$query = "SELECT * FROM $code order by no desc"; 
$result = mysql_query($query); 
if(!$result) 
{
    echo("QUERY_ERROR");
	exit; 
}  
$total = mysql_num_rows($result);

if(!total){
	echo ("<center>아직 등록된 글이 없습니다.</center>");
}else{

echo ("
	<table border=0 bordercolor='#000000' align='center'><td>
	<table align='center'>
	<tr>
	<td></td>
	<td colspan = '1' align='left'>
		<a href='http://www.hello-crm.com/pastel/board.php3?db=pub_anounce' target='_blank'><font size='2' color='#ffff00'>
		<u>공지/개발/납품</u></font></a></td>
	</tr><tr><td height='10'></td></tr>
	");
			
$counter = 0;

while($counter < 5):
	$no = mysql_result($result,$counter,"no");
	$title = mysql_result($result,$counter,"usrtitle");
	$hit = mysql_result($result,$counter,"hit");
	$cnter = $counter + 1;	
echo (" 
	<tr>
	<td width='15'><font size='2' color='#ffbb00'>$cnter</font></td>
	<td width='250'><font size='2' color='#ffffff'>
  <a href='http://www.hello-crm.com/pastel/nview.php3?db=$code&no=$no'
  target='displaywindow'
  onclick=\"childwin=window.open('','displaywindow','toolbar=no, menubar=no, resizable=no,width=500,height=400'); childwin.focus();\">
		$title</a></font></td>
	</tr>
	");
	
	$counter = $counter + 1;
endwhile;
}

echo("
	</table></td>
	</table>
	</font>
	</div>
	");

?>