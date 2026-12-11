<?
// Notice View...
$code = "new_win_open";
$opencti="The oldest and the best CTI, 한별전자(주)";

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

$query = "SELECT * FROM $code where no = $no"; 
$result = mysql_query($query); 
if(!$result) 
{
    echo("QUERY_ERROR");
	exit; 
}  

$no = mysql_result($result,0,"no");
$title = mysql_result($result,0,"usrtitle");
$contents = mysql_result($result,0,"contents");
$hit = mysql_result($result,0,"hit");
$dates = mysql_result($result,0,"filluptime");

  $dates = date("Y/m/d a (h:i)", $dates);
  $dates = eregi_replace("am", "오전",$dates);
  $dates = eregi_replace("pm", "오후",$dates);
  
echo ("
	<html><title>한별전자(주), KOSATREC 주요 공지/개발/납품 사항</title><body>
	<table border='0' align='center' width='480'>
	<tr>
	<td align=left width=400><font size='2' color=darkgreen>작성일:</font> <font size='2' color=deeppink>$dates</font>
	</td>
	<td align=right width=80>
	<font size=2>조회수:$hit</font>
	</td></tr></table>

	<table align='center' cellspacing='1' cellpadding='1'>
	<tr bgcolor='#004444'><td bgcolor='#004444'>
	<table>
	<td bgcolor='#eeede5' align='center' width='478'>$title</td>
	</table>
	</td>
	</tr>
	</table>
	
	<table>
	<tr>
	<td colspan=2><br><font size=2>$contents</font><p></td>
	</tr>
	</table>
	
	<hr width='480' color='#eeede5'>
	<center>
	<font size='2'>$opencti</font>
	</center>
	</body>
	</html>
	");

?>