<?
echo "OK";
// DEbuged on April 12, 2002 by knt.

require "board_config/$db/config.php3";
require "head_tail.php3";
require "function.php3";
require "error_table.php3";
$user_ip="$REMOTE_ADDR";
$shop_dir_path="$shop_dir/user_check/$user_ip";

$admin_pass_path="$shop_dir/admin_pass/$user_ip.txt";

if ($write_type == 3){
	if (!is_file($admin_pass_path)) {
	  head($db,$user_ip);
	  echo"
	  관리자만 등록할 수 있습니다.<br>
	  관리자 비밀번호를 입력하십시오.<br>
	  <form method=post action=admin_login.php3>
	  <input type=hidden name=db value='$db'>
	  <input type=password name=admin_pass size=20>
	  <input type=submit name=login value=' 확인 '>
	  ";
	  tail($db);
	  exit;
	}
}elseif ($write_type == 2){
  $shop_dir_path="$shop_dir/user_check/$user_ip";
	if (!is_file($shop_dir_path)) {
	  head($db,$user_ip);
	  error_table_head_error($db);
	  echo"
	  회원만 이용할 수 있습니다.<br>
	  회원로그인 후 다시 이용하십시오.<br>

	  <table border=0>
	  <FORM name=user2 METHOD=POST ACTION=user_login.php3>
	  <input type=hidden name=mode value='login'>
	  <input type=hidden name=go_path value='delete'>
	  <input type=hidden name=db value='$db'>
	  <input type=hidden name=no value='$no'>
	  <input type=hidden name=page value='$page'>
	  <tr><td><font color=black>아 이 디:</font></td><td><input type=text name=user_id value=\"$user_id\" size=15 style=\"font: 9pt 굴림; border:1 solid black;\"></td></tr>
	  <tr><td><font color=black>비밀번호:</font></td><td><input type=password name=user_pass size=15 style=\"font: 9pt 굴림; border:1 solid black;\">
	  <input type=submit name=user_login value=확인 style=\"font: 9pt 굴림; border:1 solid black;\">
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

$connect = mysql_connect("$hostname","$user","$password");
mysql_select_db("$database",$connect);

$result = mysql_query("SELECT * FROM $db
  WHERE no=$no", $connect);

$view = mysql_fetch_array($result);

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
	  head($db,$user_ip);
	  echo "
	  <center>
	  <table border='0' cellspacing='0' cellpadding='0' bgcolor='$list_line' width='350'><tr><td width='100%'>
	  <table border='0' width='350' cellspacing='1' cellpadding='3'>
	  <form method=post action=delete.php3>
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
	  </table></td></tr></table>
	  </center>
	  </form>
	  ";
	  echo "</td></tr></table>";
	  tail($db);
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
		  head($db,$user_ip);
		  error_table_head_error($db);
		  echo "
		  <font color=blacK>비밀번호가 맞지 않습니다.<br>다시 입력바랍니다.</font>
		  ";
		  error_table_tail_error();
		  echo "</td></tr></table>";
		  tail($db);
		  exit;
		}
	}
}

  //HTML사용 못하도록
  $view[usrname] = htmlspecialchars($view[usrname]);
  $view[usremail] = htmlspecialchars($view[usremail]);

head($db,$user_ip);
echo "
<table border='0' cellspacing='0' cellpadding='0' bgcolor='$list_line' width='$main_size'><tr><td width='100%'>
<form method='post' action='run.php3' enctype='multipart/form-data'>
<input type='hidden' name='db' value='$db'>
<input type='hidden' name='run_mode' value='remove'>
<input type='hidden' name='delno' value='$no'>
<input type='hidden' name='page' value='$page'>
<table border='0' width='$main_size' cellspacing='1' cellpadding='3'>

<tr>
<td bgColor='$list_title_back' align='center' width='100'><font color=$list_title_text>작성자명</td>
<td bgColor='$list_back' align='left'><font color=$list_text>$view[usrname]</td>
</tr>
<tr>
<td bgColor='$list_title_back' align='center' width='100'><font color=$list_title_text>전자우편</td>
<td bgColor='$list_back' align='left'><font color=$list_text>$view[usremail]</td>
</tr>
<tr>
<td bgColor='$list_title_back' align='center' width='100'><font color=$list_title_text>글 번호</td>
<td bgColor='$list_back' align='left'><font color=$list_text>$view[num]</td>
</tr>
<tr>
<td bgColor='$list_title_back' align='center' width='100'><font color=$list_title_text>글 제목</td>
<td bgColor='$list_back' align='left'><font color=$list_text>$view[usrtitle]</td>
</tr>
<tr>
<td bgColor='$list_title_back' align='center' width='100'><font color=$list_title_text>조회수</td>
<td bgColor='$list_back' align='left'><font color=$list_text>$view[hit]</td>
</tr>
<tr>
<td bgColor='$list_title_back' align='center' width='100'><font color=$list_title_text>본문</td>
<td bgColor='$list_back' align='left'><font color=$list_text>$view[contents]</td>
</tr>
";

	if (!is_file($shop_dir_path)) {
	  echo "
<tr>
<td bgColor='$list_title_back' align='center' width='100'><font color=$list_title_text>비밀번호</td>
<td bgColor='$list_back' align='left'><font color=$list_text><input type='password' name='delpw' style=\"font: 9pt 굴림; border:1 solid black;\"></td>
</tr>
	  ";
	}

echo"
</table></td></tr></table>

<table border=0 width=$main_size><tr><td align=right>
<input type='submit' value=' 삭 제' style=\"font: 9pt 굴림; border:1 solid black;\"> <input type='button' onclick=javascript:history.back() value=' 이 전 ' style=\"font: 9pt 굴림; border:1 solid black;\">
</td></tr></form></table>
";

echo "</td></tr></table>";
tail($db);

mysql_close($connect);
?>