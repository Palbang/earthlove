
<?
require "board_config/$db/config.php3";
require "function.php3";
require "head_tail.php3";
require "error_table.php3";
$user_ip="$REMOTE_ADDR";

  error_board ();

if ($read_type == 1){
  $shop_dir_path="$shop_dir/user_check/$user_ip";
	if (!is_file($shop_dir_path)) {
	  head($db,$user_ip);
	  error_table_head_error($db);
	  echo"
	  회원만 내용을 확인할 수 있습니다.<br>
	  회원로그인 후 다시 이용하십시오.<br>

	  <table border=0>
	  <FORM name=user2 METHOD=POST ACTION=user_login.php3>
	  <input type=hidden name=mode value='login'>
	  <input type=hidden name=go_path value='view'>
	  <input type=hidden name=db value='$db'>
	  <input type=hidden name=no value='$no'>
	  <input type=hidden name=page value='$page'>
	  <tr><td><font color=black>아 이 디:</font></td><td><input type=text name=user_id value=\"$user_id\" size=15 style=\"font: 9pt 굴림; border:1 solid $list_line;\"></td></tr>
	  <tr><td><font color=black>비밀번호:</font></td><td><input type=password name=user_pass size=15 style=\"font: 9pt 굴림; border:1 solid $list_line;\">
	  <input type=submit name=user_login value=확인 style=\"font: 9pt 굴림; background-color:$list_title_back; border:1 solid $list_line;\">
	  </td></tr>
	  </form>
	  </table>

	  ";
	  error_table_tail_ok();
	  echo "</td></tr></table>";
	  tail($db);
	  exit;
	}
}

$hostname = "localhost";
$user = "root";
$password = "wkfy";

error_board ();
$connect = mysql_connect("$hostname","$user","$password");
mysql_select_db("$database",$connect);

  $updok = mysql_query("UPDATE $db SET hit = hit + 1 WHERE no=$no", $connect); //조회수 추가
  $result = mysql_query("SELECT * FROM $db WHERE no=$no", $connect);
  $result2 = mysql_query("SELECT COUNT(*) FROM $db ORDER BY idx DESC",$connect);
  $tlpn[num] = mysql_result($result2, 0, "COUNT(*)");
  $view = mysql_fetch_array($result);

  //HTML사용 못하도록
  $view[usrname] = htmlspecialchars($view[usrname]);
  $view[usremail] = htmlspecialchars($view[usremail]);

  $dates = date("Y/m/d a (h:i)", $view[filluptime]);
  $dates = eregi_replace("am", "오전",$dates);
  $dates = eregi_replace("pm", "오후",$dates);

head($db,$user_ip);



if ($subject_html_type != 1){
  $view[usrtitle]=html_enable_subject($view[usrtitle]);
}


if ($html_type != 1){
  $view[contents] = eregi_replace("<br>", "entercode",$view[contents]);
  $view[contents]=html_enable_subject($view[contents]);
  $view[contents] = eregi_replace("entercode", "<br>",$view[contents]);
}

if ($view[data_read_type] == 1){
	if ($line_pass == ""){
	  echo "
	  <center>
	  <table border='0' cellspacing='0' cellpadding='0' bgcolor='$list_line' width='350'><tr><td width='100%'>
	  <table border='0' width='350' cellspacing='1' cellpadding='3'>
	  <form method=post action=view.php3>
	  <input type=hidden name=db value='$db'>
	  <input type=hidden name=no value='$no'>
	  <input type=hidden name=page value='$page'>
	  <tr>
	  <td bgColor='$list_title_back' align='left'><font color=$list_title_text><b>&nbsp;&nbsp;Login!</b></td>
	  </tr>
	  <tr>
	  <td bgColor='$list_back' align='center'><font color=$list_text>
	  <br>
	  <table border=0>
	  <tr><td colspan=2><font color=$list_text>선택하신 게시물은 작성자가 비공개로 하였습니다.<br>보시려면 게시물 작성시 입력한 비밀번호가 필요합니다. </td></tr>
	  <tr><td><font color=$list_text>비밀번호 : </td><td><input type=password name=line_pass size=20 style=\"font: 9pt 굴림; border:1 solid $list_line;\"> <input type=submit name=admin_login value=' 확 인 ' style=\"font: 9pt 굴림; background-color:$list_title_back; border:1 solid $list_line;\"></font></td></tr>
	  </table>
	  <br>
	  </td>
	  </tr>
	  </table>
	  </td></tr></table>
	  </center>
	  </form>
	  ";
	  exit;
	}else{
	  $origi = substr($view[usrpasswd], 0, 2);

	  //Admin Pass Open
	  $admin_pass_file_path="board_config/$db/pass.lock";
	  $admin_pass_value=file("$admin_pass_file_path");
		for($i=0;$i<sizeof($admin_pass_value);$i=1) {
		  $pass_value="$admin_pass_value[$i]";
		}

	  $inppw = crypt($line_pass, $origi);
	  $inppw2 = crypt($line_pass, bb);

		if ($view[usrpasswd] != $inppw && $pass_value != $inppw2){
		  error_table_head_error($db);
		  echo "
		  <font color=blacK>비밀번호가 맞지 않습니다.<br>다시 입력바랍니다.</font>
		  ";
		  error_table_tail_error();
		  exit;
		}
	}
}

echo "

<table border='0' cellspacing='0' cellpadding='0' width='$main_size'>
<tr>
<td align=left><font color=darkgreen>작성일:</font> <font color=deeppink>$dates</font>
";

if ($write_ip_type == 1){
  echo " from : $view[ipaddress]</td>";
}else{
  echo "</td>";
}

echo "
<td align=right>
전체 게시물수 : $tlpn[num], 글번호 : $view[no]
";

if ($view[filename1] != "" || $view[filename2] != "" || $view[filename3] != "" || $view[filename4] != "" || $view[filename5] != ""){
  echo ", 다운로드 : $view[download_hit]";
}

echo "
</td></tr></table>

<table border='0' cellspacing='0' cellpadding='0' bgcolor='$list_line' width='$main_size'><tr><td width='100%'>
<table border='0' width='$main_size' cellspacing='1' cellpadding='3'>
<tr>
<td bgColor='$list_title_back' align='center'><font color=$list_title_text><b>$view[usrtitle]</b></td>
</tr>
</table></td></tr></table>

<table border='0' width='$main_size'><tr><td>
";

if ($write_id_type == 1){
	if ($view[user_id] == ""){
	  $view[user_id]="비회원";
	}

	if ($view[user_id] == "root"){
	  $view[user_id]="관리자";
	}

	if ($view[user_id] == "관리자"){
	  echo "담당자 : $view[usrname] ($view[user_id])";
	}else{
	  echo "글쓴이 : $view[usrname]";
//	  echo "글쓴이 : $view[usrname] ($view[user_id])";
	}


}else{
  echo "글쓴이 : $view[usrname]";
}

if ($view[usremail] != ""){
  echo " <a href='mailto:$view[usrname] <$view[usremail]>' onMouseOver=\"window.status=('Send mail to $view[usrname] ($view[usremail])'); return true;\"><img src=./images/mail.gif border=0></a> $view[usremail]<br>";
}else{
  echo "<br>";
}

echo "<br><br><font color=black>$view[contents]</font><br><br><br>";



if ($vote_type == 1){
	if ($view[vote_check] == 1){
	  echo "
	  <table border='0' cellspacing='0' cellpadding='0' width='100%'><tr>
	  <td align=right>
	  (찬반투표 결과 : <font color=darkgreen>찬성 $view[vote1]표</font>, <font color=deeppink>반대 $view[vote2]표</font>)<br>
	  ";
		if ($user_vote_check != $no){
		  echo "
		  <table border='0' cellspacing='0' cellpadding='0'>
		  <form method=post action=vote.php3>
		  <input type=hidden name=db value='$db'>
		  <input type=hidden name=no value='$no'>
		  <input type=hidden name=page value='$page'>
		  <tr>
		  <td>투표참여 : 찬성 </td><td><input type=radio name=vote value='1' checked></td><td>, 반대 </td><td><input type=radio name=vote value='2'></td><td> <input type=submit name=submit value='참여' style='font: 9pt 굴림; border:1 solid black;'></td>
		  </tr></form></table>
		  ";
		}
	  echo "</td></tr></table>";
	}
}




if ($view[filename1] != "" || $view[filename2] != "" || $view[filename3] != "" || $view[filename4] != "" || $view[filename5] != ""){
  echo "
  <br>
  <table border='0' cellspacing='0' cellpadding='0' bgcolor='black' width='100%'><tr><td width='100%'>
  <table border='0' width='100%' cellspacing='1' cellpadding='3'>
  <tr>
  <td bgColor='#FFCC00' align='left'><font color=black>
  <table border=0>
  <tr><td colspan=2><font color=blacK>
  ";
}


	if ($view[filename1] != "") {
	  $filepath1="upload/$db/$view[filluptime]/$view[filename1]";
			if (!is_file($filepath1)) {
			  echo("<font color=white>▶</font> <font color=darkred>$view[filename5] 파일은 전송용량을 초과하여 다운받을 수 없습니다.</font><br>");
			}else{
			  echo("
			  <font color=white>▶</font> <a href='dn.php3?db=$db&no=$view[no]&file_name=$view[filename1]'>내려받기</a> $file_link1 ($view[filename1] : $view[filesize1] Bytes)<br>
			  ");
			}
	}


	if ($view[filename2] != "") {
	  $filepath2="upload/$db/$view[filluptime]/$view[filename2]";
			if (!is_file($filepath2)) {
			  echo("<font color=white>▶</font> <font color=darkred>$view[filename5] 파일은 전송용량을 초과하여 다운받을 수 없습니다.</font><br>");
			}else{
			  echo("
			  <font color=white>▶</font> <a href='dn.php3?db=$db&no=$view[no]&file_name=$view[filename2]'>내려받기</a> ($view[filename2] : $view[filesize2] Bytes)<br>
			  ");
			}
	}


	if ($view[filename3] != "") {
	  $filepath3="upload/$db/$view[filluptime]/$view[filename3]";
			if (!is_file($filepath3)) {
			  echo("<font color=white>▶</font> <font color=darkred>$view[filename5] 파일은 전송용량을 초과하여 다운받을 수 없습니다.</font><br>");
			}else{
			  echo("
			  <font color=white>▶</font> <a href='dn.php3?db=$db&no=$view[no]&file_name=$view[filename3]'>내려받기</a> ($view[filename3] : $view[filesize3] Bytes)<br>
			  ");
			}
	}


	if ($view[filename4] != "") {
	  $filepath4="upload/$db/$view[filluptime]/$view[filename4]";
			if (!is_file($filepath4)) {
			  echo("<font color=white>▶</font> <font color=darkred>$view[filename5] 파일은 전송용량을 초과하여 다운받을 수 없습니다.</font><br>");
			}else{
			  echo("
			  <font color=white>▶</font> <a href='dn.php3?db=$db&no=$view[no]&file_name=$view[filename4]'>내려받기</a> ($view[filename4] : $view[filesize4] Bytes)<br>
			  ");
			}
	}


	if ($view[filename5] != "") {
	  $filepath5="upload/$db/$view[filluptime]/$view[filename5]";
			if (!is_file($filepath5)) {
			  echo("<font color=white>▶</font> <font color=darkred>$view[filename5] 파일은 전송용량을 초과하여 다운받을 수 없습니다.</font><br>");
			}else{
			  echo("
			  <font color=white>▶</font> <a href='dn.php3?db=$db&no=$view[no]&file_name=$view[filename5]'>내려받기</a> ($view[filename5] : $view[filesize5] Bytes)<br>
			  ");
			}
	}


if ($view[filename1] != "" || $view[filename2] != "" || $view[filename3] != "" || $view[filename4] != "" || $view[filename5] != ""){
  echo "
  </td></tr></table>
  </font></td></tr></table>
  </td></tr></table>
  ";
}



  $next_value = mysql_query("SELECT * FROM $db WHERE idx > $view[idx] order by idx limit 1", $connect);
  $next_value_view = mysql_fetch_array($next_value);

  $prev_value = mysql_query("SELECT * FROM $db WHERE idx < $view[idx] order by idx DESC limit 1", $connect);
  $prev_value_view = mysql_fetch_array($prev_value);


//날씨

  echo "<br><table border=0 width=100%><tr><td align=left>";

echo "</td>";

if ($weather == 1){
  $weather_time = date("n", $view[filluptime]);
echo "<td align=right><table border=0>";
	if ($view[weather] == 1){

		if ($weather_time == 1 || $weather_time == 2 || $weather_time == 3 || $weather_time == 4 || $weather_time == 11 || $weather_time == 12){
		  echo "<tr><td><img src=./images/weather1.gif border=0></td><td> 오늘은 햇살이 비춰서 따뜻하고 좋네요.</td></tr>";
		}else{
		  echo "<tr><td><img src=./images/weather1.gif border=0></td><td> 오늘은 뜨거운 햇살이 비춰서 많이 더워요.</td></tr>";
		}

	}elseif ($view[weather] == 2){

		if ($weather_time == 1 || $weather_time == 2 || $weather_time == 3 || $weather_time == 4 || $weather_time == 11 || $weather_time == 12){
		  echo "<tr><td><img src=./images/weather2.gif border=0></td><td> 오늘은 비가내려서 더 추워진 것 같아요.</td></tr>";
		}else{
		  echo "<tr><td><img src=./images/weather2.gif border=0></td><td> 오늘은 비가내려서 상쾌하고 시원해요.</td></tr>";
		}

	}elseif ($view[weather] == 3){

		if ($weather_time == 1 || $weather_time == 2 || $weather_time == 3 || $weather_time == 4 || $weather_time == 11 || $weather_time == 12){
		  echo "<tr><td><img src=./images/weather3.gif border=0></td><td> 오늘은 하늘에 구름이 많아서 추워요.</td></tr>";
		}else{
		  echo "<tr><td><img src=./images/weather3.gif border=0></td><td> 오늘은 하늘에 구름이 많아서 좀 시원하네요.</td></tr>";
		}

	}elseif ($view[weather] == 4){
	  echo "<tr><td><img src=./images/weather4.gif border=0></td><td> 오늘은 비가 오려는지 먹구름이 잔뜩 있고 많이 찌푸렸어요.</td></tr>";
	}elseif ($view[weather] == 5){
	  echo "<tr><td><img src=./images/weather5.gif border=0></td><td> 오늘은 하얀눈이 펑펑 내리네요.</td></tr>";
	}

  echo "</table>";
}

echo "</td></tr></table>";




  echo"
</td></tr></table>

  <table border='0' cellspacing='0' cellpadding='0' width='$main_size'><tr><td><hr width='100%' size='1'></td></tr></table>

<!-- 하단 아이콘 -->
<table border=0 width=$main_size><tr>
<td align=left>
";


  mysql_close($connect);


echo "</td></tr></table>";
tail($db);

?>
</body>