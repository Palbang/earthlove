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
	<table border='0' align='center'>
	<tr>
	<td colspan = '2' align='center'>
		<a href='http://www.hello-crm.com/pastel/board.php3?db=pub_anounce' target='_blank'><font size='2' color='#ffff00'>
		공지사항/개발내용</font></a></td>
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
	<td width='20'><font size='2' color='#ffffff'>$cnter</font></td>
	<td width='250'><font size='2' color='#ffffff'>
		<a href=\"javascript:window.open('http://www.hello-crm.com/pastel/pn_inview.php3?db=$code&no=$no', '', 'toolbar=no, location=no, directories=no, status=no, menubar=no, width=450, height=300'), self.close(), return false; \">
		$title</a></font></td>
	</tr>
	");
	
	$counter = $counter + 1;
endwhile;
}

echo("
	</table>
	</font>
	</div>
	");

?>