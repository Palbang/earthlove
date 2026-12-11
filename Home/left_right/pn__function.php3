<?

function arti_list() {

  error_board ();
  global $db, $page, $mode, $keyword, $search_type; #Nobody로 전달받을 변수선언

$start_time = microtime();
	if ($mode == "search"){
		if ($keyword == ""){
		  error_table_head_error($db);
		  echo "
		  검색오류!<br>
		  검색어를 입력하세요.
		  ";
		  error_table_tail_error();
		  exit;
		}
	}


  require "board_config/$db/config.php3";



  $connect = mysql_connect("$hostname","$user","$password");
  mysql_select_db("$database",$connect);


if ($sort_type == 1){
  $sort_c_name="idx";
}elseif ($sort_type == 2){
  $sort_c_name="hit";
}


if ($sorting_type == 1){
  $sorting_value="DESC";
}elseif ($sorting_type == 2){
  $sorting_value="ASC";
}

	if ($mode != "search"){
	  $result = mysql_query("SELECT * FROM $db ORDER BY $sort_c_name $sorting_value",$connect);
	  $result2 = mysql_query("SELECT COUNT(*) FROM $db ORDER BY $sort_c_name $sorting_value",$connect);
	  $tlpn[num] = mysql_result($result2, 0, "COUNT(*)");
	}else{
		if ($search_type == 1){
		  $result = mysql_query("SELECT * FROM $db WHERE usrname LIKE '%$keyword%' ORDER BY $sort_c_name $sorting_value",$connect);
		  $result2 = mysql_query("SELECT COUNT(*) FROM $db WHERE usrname LIKE '%$keyword%' ORDER BY $sort_c_name $sorting_value",$connect);
		}elseif ($search_type == 2){
		  $result = mysql_query("SELECT * FROM $db WHERE usrtitle LIKE '%$keyword%' ORDER BY $sort_c_name $sorting_value",$connect);
		  $result2 = mysql_query("SELECT COUNT(*) FROM $db WHERE usrtitle LIKE '%$keyword%' ORDER BY $sort_c_name $sorting_value",$connect);
		}elseif ($search_type == 3){
		  $result = mysql_query("SELECT * FROM $db WHERE contents LIKE '%$keyword%' ORDER BY $sort_c_name $sorting_value",$connect);
		  $result2 = mysql_query("SELECT COUNT(*) FROM $db WHERE contents LIKE '%$keyword%' ORDER BY $sort_c_name $sorting_value",$connect);
		}

	  $result3 = mysql_query("SELECT COUNT(*) FROM $db ORDER BY $sort_c_name $sorting_value",$connect);
	  $tlpn[num] = mysql_result($result2, 0, "COUNT(*)");
	  $tlpn[num2] = mysql_result($result3, 0, "COUNT(*)");
	}


  $res_count = "$tlpn[num]"; // 총 데이터 수
$line_count_value=$tlpn[num];
  $max_line ="$page_qua"; // 페이지당 보여줄 데이터 갯수
  $max_page ="10";

	if($page < 1){
	  $page=1; // 현재 페이지 값이 없을경우 1로 설정
	}
  $start = ($page-1)*$max_line; // 넘어온 페이지 값으로 시작 값을 설정
  $end = $start+$max_line; // 데이터를 뿌려줄 끝 값을 구한다.
  $over_page= floor($start/($max_line*$max_page)); // 보여줄 페이지수의 이상인경우 얼마만큼 많나 표시


	if($res_count % $max_line) {
	  $total_page= intval($res_count / $max_line) + 1;
	}else {
	  $total_page= $res_count / $max_line;
	}

  //$total_page = floor($res_count/$max_line+1); // 총 페이지수를 구한다.

	if($end > $res_count){
	  $end=$res_count;
	}

	if($page>$total_page){ // 현재페이지가 총페이지보다 클경우 총페이지를 현재페이지로
	  $page=$total_page;
	}

	if ($mode != "search"){
	  echo("<table border=0 cellspacing=0 cellpadding=0 width=$main_size><tr><td align=right><font color=black>총 게시물수 : $tlpn[num], 전체페이지 : $total_page, 현재페이지 : $page</font></td></tr></table>");
	}else{
	  echo("<table border=0 cellspacing=0 cellpadding=0 width=$main_size><tr><td align=right><font color=black>총 게시물수 : $tlpn[num2], 검색된 자료수 : $tlpn[num],  전체페이지 : $total_page, 현재페이지 : $page</font></td></tr></table>");
	}

echo "
<table border='0' cellspacing='0' cellpadding='0' bgcolor='$list_line' width='$main_size'><tr><td width='100%'>
<table border='0' width='$main_size' cellspacing='1' cellpadding='3'>
<tr>
<td bgColor='$list_title_back' align='center' width='50'><font color=$list_title_text>번호</td>
<td bgColor='$list_title_back' align='center'><font color=$list_title_text>제목</td>

";

if ($date_type == 1){
  echo "<td bgColor='$list_title_back' align='center' width='70'><font color=$list_title_text>작성일</td>";
}

echo "
<td bgColor='$list_title_back' align='center' width='50'><font color=$list_title_text>조회</td>
</tr>
";
	while($list = mysql_fetch_array($result)) { //$result 값이 0 일때까지 반복한다.
		if( ($i >= $start) && ($i < $end) ) {

if ($list_no_value_type == 0){
  $list_count_value=$i;
  $list_count_value=$tlpn[num] - $list_count_value;
}else{
  $list_count_value=$list[idx];
}

  $intime = time();
  $new_date = date("Ymd", $intime);
  $data_date = date("Ymd", $list[filluptime]);

			if ($list[num] == "0") $list[num] = "&nbsp;";
			  $blanktitle = "";
			  $check_count="0";

				for ($j=1; $j <= $list[replydepth]; $j++) {

				  $result_check = mysql_query("SELECT * FROM $db WHERE no=$list[replyfrom]", $connect);
				  $check_value = mysql_fetch_array($result_check);

				  $result_check2 = mysql_query("SELECT * FROM $db WHERE no=$list[replyto]", $connect);
				  $check_value2 = mysql_fetch_array($result_check2);

				  $reply_check = mysql_query("SELECT * FROM $db WHERE idx > $list[idx] order by idx limit 1", $connect);
				  $reply_check_view = mysql_fetch_array($reply_check);


					if ($reply_check_view[replyto] == "$list[replyto]"){
						  $blanktitle .= "&nbsp;&nbsp;";
					}

				  $check_count++;

					if ($check_count == 1){
					  $blanktitle = eregi_replace("\&nbsp\;\&nbsp\;", '' ,$blanktitle);
					}

					if ($check_value2 != ""){
					  $blanktitle .= "&nbsp;&nbsp;";
					}

				}

				  $retitle = "";

				if ($list[replydepth] == 1) {
					if ($new_date == $data_date){
					  $retitle = "<b>Re:</b> "; //New
					}else{
					  $retitle = "<b>Re:</b> ";
					}
				}elseif ($list[replydepth] == 0) {
					if ($new_date == $data_date){
					  $retitle = "<img src=./images/wclose.gif border=0> "; //New
					}else{
					  $retitle = "<img src=./images/wclose.gif border=0>";
					}
				}else {
				  //$retitle .= "RE*$list[replydepth]: ";
					if ($new_date == $data_date){
					  $retitle .= "<b>Re:</b> "; //New
					}else{
					  $retitle .= "<b>Re:</b> ";
					}
				}



		  $dates = date("Y/m/d", $list[filluptime]);

  //HTML사용 못하도록
  $list[usrname] = htmlspecialchars($list[usrname]);
  $list[usremail] = htmlspecialchars($list[usremail]);

			if ($list[usremail] != ""){
			  $list[usrname]="<a href='mailto:$list[usrname] <$list[usremail]>' onMouseOver=\"window.status=('Send mail to $list[usrname] ($list[usremail])'); return true;\">$list[usrname]</a>";
			}



if ($subject_html_type != 1){
  $list[usrtitle]=html_enable_subject($list[usrtitle]);
}

$subject_value="$list[usrtitle]";
$subject_value=cutstr($subject_value,$subject_text_qua);

echo "
<tr onMouseOver=this.style.backgroundColor='$list_over_color' onMouseOut=this.style.backgroundColor='$list_back' bgColor='$list_back'>
<td align='center'><font color=$list_text>$list_count_value</td>
<td align='left'><font color=$list_text>
<table border=0 cellspacing='0' cellpadding='0'><tr><td>$blanktitle $retitle</td><td>&nbsp;<a href='view.php3?db=$db&no=$list[no]&page=$page' onMouseOver=\"window.status=('Page $page, Number $list[no]'); return true;\">$subject_value </a></td></tr></table>
</td>
<td align='center'><font color=$list_text>$list[usrname]</td>
";

if ($date_type == 1){
  echo "<td align='center'><font color=$list_text>$dates</td>";
}

echo "
<td align='center'><font color=$list_text>$list[hit]</td>
</tr>
";



		}
	  $i++;
	}


	if ($tlpn[num] < 1){
	  echo("<tr bgcolor=$list_back><td align='center' colspan='5'><font color=black>입력된 자료가 없습니다.</font></td></tr>");
	}


echo "</table></td></tr></table>";

echo "<table border=0 width=$main_size><tr><td align=center>";
//페이지별 분류

  $max_page=$max_page-1;
  $next_print = $max_page/2;
  $page_view = $next_print;
  $page_s=$total_page; //총 페이지 수?
  $page_no=$page; //현재 페이지 번호?
  $prev_page_no = $page_no - 1; // prev의 페이지 번호
  $next_page_no = $page_no + 1; // next의 페이지 번호


	if(($page_no - $page_view) <= 0) { // 다음장이 없을때
	  $prev_list_no = 0;
	}elseif(($page_no - ($page_view * 2 + 1)) <=0) {
// 다음장 중앙까지 갈 수 없을 때
	  $prev_list_no = 1;
	}else { // 한계까지 갈 수 있을 때
	  $prev_list_no = $page_no - ($page_view * 2 + 1);
	}

	if(($page_no + $page_view) > $page_s) { // 뒷장이 없을때
	  $next_list_no = 0;
	}elseif(($page_no + ($page_view * 2 + 1)) >$page_s) {
// 다음장 중앙까지 갈 수 없을 때
	  $next_list_no = $page_s;
	}else { // 한계까지 갈 수 있을 때
	  $next_list_no = $page_no + ($page_view * 2 + 1);
	}

	if($prev_list_no == 0) {
		if ($page_no >= 1){
		  echo("<font face='돋움' color='#4F4F4F'><b>Prev</b></font>\n");
		}
	}else {
		if ($mode != "search"){
		  echo("<a href='board.php3?db=$db&page=$prev_list_no' onMouseOver=\"window.status=('db $db, page $prev_list_no'); return true;\"><font face='돋움' color='black'>이전</font></a>\n");
		}else{
		  echo("<a href='board.php3?db=$db&search_type=$search_type&keyword=$keyword&mode=search&page=$prev_list_no' onMouseOver=\"window.status=('db $db, page $prev_list_no'); return true;\"><font face='돋움' color='black'>이전</font></a>\n");
		}
	}

	if($prev_page_no >= 1) { // 앞 페이지가 존재하면
		if ($mode != "search"){
		  echo("<a href='board.php3?db=$db&page=$prev_page_no' onMouseOver=\"window.status=('db $db, page $prev_page_no'); return true;\"><font face='돋움' color='black'>◀</font></a> .. \n");
		}else{
		  echo("<a href='board.php3?db=$db&search_type=$search_type&keyword=$keyword&mode=search&page=$prev_page_no' onMouseOver=\"window.status=('db $db, page $prev_page_no'); return true;\"><font face='돋움' color='black'>◀</font></a> .. \n");
		}
	}else { // 존재하지 않으면
		if ($page_no >= 1){
		  echo("<font face='돋움' color='#4F4F4F'>◁</font> .. \n");
		}
	}


	if(($page_no - $page_view) <=0) {
	  $start_page = 1;
	}elseif(($page_no + $page_view) > $page_s) {
	  $start_page = $page_s - ($page_view * 2);
		if($start_page <= 0) {
		  $start_page = 1;
		}
	}else{
	  $start_page = $page_no - $page_view;
	}


	for($a=0,$page_tmp = $start_page;
	  $page_s >= $page_tmp && $a < ($page_view * 2 + 1);$a++) {
	  $page_tmp=number_format($page_tmp, 0); //소숫점 자르기

		if($page_no == $page_tmp) {
		  echo("<font face='돋움' color='red'>[$page_tmp] </font>\n");
		}else {
			if ($mode != "search"){
			  echo("<a href='board.php3?db=$db&page=$page_tmp' onMouseOver=\"window.status=('db $db, page $page_tmp'); return true;\"><font face='돋움' color='black'>[$page_tmp]</font></a>\n");
			}else{
			  echo("<a href='board.php3?db=$db&search_type=$search_type&keyword=$keyword&mode=search&page=$page_tmp' onMouseOver=\"window.status=('db $db, page $page_tmp'); return true;\"><font face='돋움' color='black'>[$page_tmp]</font></a>\n");
			}
		}
	  $page_tmp ++;
	}

	if($next_page_no <= $page_s) { // next가 존재하면
		if ($mode != "search"){
		  echo(".. <a href='board.php3?db=$db&page=$next_page_no' onMouseOver=\"window.status=('db $db, page $next_page_no'); return true;\"><font face='돋움' color='black'>▶</font></a>\n");
		}else{
		  echo(".. <a href='board.php3?db=$db&search_type=$search_type&keyword=$keyword&mode=search&page=$next_page_no' onMouseOver=\"window.status=('db $db, page $next_page_no'); return true;\"><font face='돋움' color='black'>▶</font></a>\n");
		}
	}else { // 존재하지 않으면
		if ($page_no >= 1){
		  echo(".. <font face='돋움' color='#4F4F4F'>▷</font> \n");
		}
	}

	if($next_list_no == 0) {
		if ($page_no >= 1){
		  echo("<font face='돋움' color='#4F4F4F'><b>Next</b></font>\n");
		}
	}else {
		if ($mode != "search"){
		  echo("<a href='board.php3?db=$db&page=$next_list_no' onMouseOver=\"window.status=('db $db, page $next_list_no'); return true;\"><font face='돋움' color='black'>다음</font></a>\n");
		}else{
		  echo("<a href='board.php3?db=$db&search_type=$search_type&keyword=$keyword&mode=search&page=$next_list_no' onMouseOver=\"window.status=('db $db, page $next_list_no'); return true;\"><font face='돋움' color='black'>다음</font></a>\n");
		}
	}

echo "</td></tr></table>";

if ($mode == "search"){
  $end_time = microtime() ;
  $start_sec = explode(" ", $start_time);
  $end_sec = explode(" ", $end_time);
  $rap_micsec =  $end_sec[0] - $start_sec[0];
  $rap_sec =  $end_sec[1] - $start_sec[1];
  $rap = $rap_sec + $rap_micsec;
  echo("\n<!--시작 : $end_time, 종료 : $start_time, 실행시간 : $rap 초-->\n");
}

  mysql_close($connect);
}


function get_page($idx) { //현재 페이지를 추출한다.
  global $tlpn, $perpage, $db;

  $mresult = $tlpn[num] - $idx;
  $get_page = intval($mresult / $perpage) + 1;

  return $get_page;
}

function error_board () {
  global $db, $no;

	if ($db == "") {
	  echo "게시판이 선택되지 않았습니다.";
	  exit;
	}
}

function view_error () {
  global $db, $no;
  require "board_config/$db/config.php3";

	if ($no != "") {
	  $connect = mysql_connect("$hostname","$user","$password");
	  mysql_select_db("$database",$connect);
	  $result = mysql_query ("SELECT * FROM $db WHERE no=$no", $connect);
	  $ok = mysql_num_rows($result);
	  mysql_close($connect);
	}

	if (($no <= 0) || (!$ok)) {
	  echo "존재하지 않는 게시물 입니다.";
	  exit;
	}

}

function check_input ($name, $title, $contents) {
	if (($name == "") || ($title == "") || ($contents == "")) {
	  echo "작성자명, 글 제목, 글 본문은 필수적으로 입력해야 합니다.";
	  exit;
	}
}


function cutstr($String, $Num)
{ 
  if(strlen($String)<$Num) 
    return $String;   
  for($i=0;$i<$Num;$i++) 
  { 
    $c=substr($String,$String[$i],1); 
    if(ord($c)>127) 
    { 
      if($i!=$Num-1) 
        $i++; 
      else break;
    } 
  } 
  return substr($String,0,$i); 
} 


function html_enable_subject($this_text) {
	global $html_enable_subject;
	if( $html_enable_subject ) return $this_text;
		else return strip_tags($this_text);
}

?>
