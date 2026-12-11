<?php	// login.php3


if (!$id)	//아이디확인
{    
 echo ("
        <script>
        window.alert('No ID !!')
        history.go(-1)
        </script>
        ");   
    exit;
}
if (!$passwd)	//passwd check
{
	echo ("
    	<script>
	window.alert('No password !!')
	history.go(-1)
	</script>
	");
	exit;
}

include "dbconn.inc";

$SQL="select * from $code where id='$id' && passwd='$passwd'";
$query = mysql_query($SQL,$sock);
$row = mysql_fetch_array($query);

if(!$row)	// wrong id and passwd
{
    echo ("
	    <script>
	    window.alert('잘못된 아디디 또는 패스워드 입니다.')
	    history.go(-1)
	    </script>
	    ");
	exit;
}
else {


if ($id == 'admin') {

$sid = md5(uniqid(rand()));
SetCookie("cooki_sid" , $sid, 0, "/");
SetCookie("cooki_admin", $id, 0, "/");
SetCookie("cooki_name", '관리자', 0, "/");

	echo("
<script>
window.alert('멤버 관리판에 연결합니다 !!');
</script>
");

echo "<meta http-equiv='refresh' content='0; URL = frame6.htm'>";
}

else {

$name = $row["name"];
$uid = $row["id"];
$dept = $row["dept"];
$sid = md5(uniqid(rand()));
SetCookie("cooki_sid", $sid , 0, "/");
SetCookie("cooki_number", $uid, 0, "/"); 
SetCookie("cooki_name", $name, 0, "/");
SetCookie("cooki_dept", $dept, 0, "/");
echo("
<script>
window.alert('학생 성적 자료에 연결합니다 !!');
</script>
");

echo "<meta http-equiv='Refresh' content='0; URL = viewbody.html?code=$code'>";
}
}

?>
