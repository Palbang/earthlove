<?php	// video_yc.php3

if (!$radiobutton)	//비디오 선택 확인
{    
 echo ("
        <script>
        window.alert('No Video !!')
        history.go(-1)
        </script>
        ");   
    exit;
}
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
if (!$pw)	//passwd check
{
	echo ("
    	<script>
	window.alert('No password !!')
	history.go(-1)
	</script>
	");
	exit;
}
if ($div == '12' or $div == '34' or $div == '56' or $div == '78')
{
	echo ("
    	<script>
	window.alert('Time passed!!')
	history.go(-1)
	</script>
	");
	exit;
}
include "dbconn.inc";

$SQL="select * from $code where id='$id' && passwd='$pw'";
$query = mysql_query($SQL,$sock);
$row = mysql_fetch_array($query);
$my_div= $row["div"];
$my_eval_video = $row["final_eval"];
  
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
elseif ($my_div != $div)
{
    echo ("
	    <script>
	    window.alert('다른 시간의 반입니다.')
	    history.go(-1)
	    </script>
	    ");
	exit;
}
elseif ($my_eval_video >= 1)
{
    echo ("
	    <script>
	    window.alert('이미 투표하셨습니다.')
	    history.go(-1)
	    </script>
	    ");
	exit;
}
else
{
########## 데이터베이스에 입력값을 삽입한다. ##########
$query = "update $code set final_eval = '$radiobutton' where id = $id";
$result = mysql_query($query, $sock);

if ($result) {
########## 리스트 출력화면으로 이동한다. ##########
  echo ("<meta http-equiv='Refresh' content='0; URL=video_ycr.html?code=$code&div=$div'>");
} else {
   error("QUERY_ERROR");
   exit;
}
}

?>
