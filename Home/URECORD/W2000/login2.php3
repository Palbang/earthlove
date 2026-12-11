<?php
	// login2.php
if (!$name)	//아이디확인
{     echo ("
        <script>
        window.alert('No Name !!')
        history.go(-1)        </script> 
       ");
       exit;
}
if (!$passwd)	//passwd check
{	echo ("
    	<script>
	window.alert('No password !!')
	history.go(-1)
	</script>
	");
	exit;
}
include "dbconn.inc";
$SQL="select * from $code where name='$name' && passwd='$passwd'";
$query = mysql_query($SQL,$dbconn);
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
$id = $row["id"];
$uid = $row["id"];
$dept = $row["dept"];
$ssid = md5(uniqid(rand()));
SetCookie("cooki_sid", $ssid , 0, "/");
SetCookie("cooki_number", $uid, 0, "/"); 
SetCookie("cooki_name", $name, 0, "/");
SetCookie("cooki_dept", $dept, 0, "/");
echo("
<script>
window.alert('학생 성적 자료에 연결합니다 !!');
</script>
");
echo "<meta http-equiv='Refresh' content='0; URL = viewbody.html?code=$code&name=$name'>";
}
}
?>