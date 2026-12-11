<!----------내용보이는 팝업 표 시작(1)
	<span id=sp_category_name></span>   <--카테고리 이름
	<span id=sp_subject></span>         <--제목
	<span id=sp_content></span>         <--내용
--------------->

<div id="showmsg" style="width:206px; height:114px; position:absolute; left:50px; top:50px; z-index:5; visibility:hidden;"> 
<table width="210" border="0" cellspacing="0" cellpadding="0">
<tr>
	<td height="4"><img src="<?=$dir?>/img/short_msg_top.gif" width="210" height="4"></td>
</tr>
<tr> 
	<td background="<?=$dir?>/img/short_msg_bg.gif"> 
		<table width="200" border="0" cellspacing="0" cellpadding="2" align="center">
		<tr> 
			<td colspan="2"><font color="#CC00FF">[<span id=sp_category_name></span>]</font>&nbsp;<font color="#990000"><span id=sp_subject></span></font>
			</td>
		</tr>
		<tr align="center" valign="top"> 
			<td colspan="2" background="<?=$dir?>/img/short_msg_dot.gif" height="1"></td>
		</tr>
		<tr> 
			<td colspan="2"><font color="#5E5E5E"><span id=sp_content></span></font>
			</td>
		</tr>
		</table>
	</td>
</tr>
<tr>
	<td height="4"><img src="<?=$dir?>/img/short_msg_bottom.gif" width="210" height="4"></td>
</tr>
</table>
</div>
<!---------내용보이는 팝업 표 끝------------->


	
	<table cellspacing='0' cellpadding='0' width='<?=$width?>' border='0' align='center'>
	<tr>
		<td align='center'>
			<a href='<?=$PHP_SELF?>?id=<?=$id?>&month=<?=$month_prev?>&year=<?=$year_prev?>'><font class=ver10 title='<?=$year_prev?>-<?=$month_prev?>'>☜</font></a>&nbsp;&nbsp;
		
			<font style='font-family:굴림;font-size:10pt;' title='$year-$month'><b><?=$year?> 년 <?=$month?> 월</b></font>&nbsp;&nbsp;
			
			<a href='<?=$PHP_SELF?>?id=<?=$id?>&month=<?=$month_next?>&year=<?=$year_next?>'><font class=ver10 title='<?=$year_next?>-<?=$month_next?>'>☞</font></a>
		</td>
	</tr>
	</table>


<table border=0 cellspacing=0 cellpadding=0 width=<?=$width?> >
<?=$memo_on_sound?>
<tr>
  <td valign=bottom align=right><?=$a_member_memo?><span onClick="swapImage('memozzz','','<?=$dir?>/img/member_memo_off.gif',0)"><?=$member_memo_icon?></span></a></td>
</tr>
</table>


	<table border=0 cellspacing=0 cellpadding=0 width=<?=$width?>>
	<tr>
		<td align=right>
			<?=$a_member_join?><img src=<?=$dir?>/img/btn_signup.gif border=0 alt="회원가입"></a>
			<?=$a_member_modify?><img src=<?=$dir?>/img/btn_myinfo.gif border=0 alt="정보수정"></a>
			<!--<?=$member_memo_icon?>-->
			<?=$a_member_memo?><img src=<?=$dir?>/img/btn_memobox.gif border=0 alt="쪽지사용"></a>
			<?=$a_login?><img src=<?=$dir?>/img/btn_login.gif border=0 alt="로그인"></a>
			<?=$a_logout?><img src=<?=$dir?>/img/btn_logout.gif border=0 alt="로그아웃"></a>
			<?=$a_setup?><img src=<?=$dir?>/img/btn_setup.gif border=0 alt="설정"></a>
		</td>
	</tr>
	</table>
<br>

	<table cellspacing=0 cellpadding=1 bordercolorlight='<?=$bordercolorlight?>' bordercolordark='<?=$bordercolordark?>' width='<?=$width?>' border=1 align='center'>
	<tr>
		<td align=center height='<?=$td_height_top?>' width='<?=$td_width?>' bgcolor='<?=$sun_bgcolor?>'><font class=ver9 color='<?=$sun_color?>'><b>일</b></font></td>
		<td align=center height='<?=$td_height_top?>' width='<?=$td_width?>' bgcolor='<?=$else_bgcolor?>'><font class=ver9 color='<?=$else_color?>'><b>월</b></font></td>
		<td align=center height='<?=$td_height_top?>' width='<?=$td_width?>' bgcolor='<?=$else_bgcolor?>'><font class=ver9 color='<?=$else_color?>'><b>화</b></font></td>
		<td align=center height='<?=$td_height_top?>' width='<?=$td_width?>' bgcolor='<?=$else_bgcolor?>'><font class=ver9 color='<?=$else_color?>'><b>수</b></font></td>
		<td align=center height='<?=$td_height_top?>' width='<?=$td_width?>' bgcolor='<?=$else_bgcolor?>'><font class=ver9 color='<?=$else_color?>'><b>목</b></font></td>
		<td align=center height='<?=$td_height_top?>' width='<?=$td_width?>' bgcolor='<?=$else_bgcolor?>'><font class=ver9 color='<?=$else_color?>'><b>금</b></font></td>
		<td align=center height='<?=$td_height_top?>' width='<?=$td_width?>' bgcolor='<?=$sat_bgcolor?>'><font class=ver9 color='<?=$sat_color?>'><b>토<b></font></td>
	</tr>
	<tr>

<? 

dbconn();


	


//count는 <tr>태그를 넘기기위한 변수. 변수값이 7이되면 <tr>태그를 삽입한다.

$count=0;

//첫번째 주에서 빈칸을 1일전까지 빈칸을 삽입
for($i=0; $i<$first; $i++){
	echo "
	<td height='$td_height' width='$td_width'>&nbsp;</td>";
	$count++;
}

//===========날짜를 테이블에 표시=================//
for($day=1;$day<=$total_day;$day++){
	$count++;


//오늘 표시
if($day==$today_day && $month==$today_month && $year==$today_year){
	$m_out_color=$today_out_color;
	$m_over_color=$today_over_color;
	$day_color=$today_color;
}

else {//오늘이 아니면...

	if ($count==1) {//일요일
		$m_out_color=$sun_out_color;
		$m_over_color=$sun_over_color;
		$day_color=$sun_color;

	}

	elseif ($count==7) {//토요일
		$m_out_color=$sat_out_color;
		$m_over_color=$sat_over_color;
		$day_color=$sat_color;

	}

	else {//평일
		$m_out_color=$else_out_color;
		$m_over_color=$else_over_color;
		$day_color=$else_color;
	}

}//오늘이 아니면...끝




echo "<td valign=top bgcolor='$m_out_color' height='$td_height' width='$td_width' onMouseOut=this.style.backgroundColor='' onMouseOver=this.style.backgroundColor='$m_over_color' style='word-break:break-all;padding:0px;'>";


$view_date = "$year/$month/$day";



//if($is_admin) {  //***관리자 라면......
//			echo "<div align=right><A HREF='write.php?$href&mode=write&subject=$view_date' onfocus=blur()><font  color='$day_color'>$day</font></a></div>";
//}
//else { //*** 관리자가 아니면 
//		echo "<font color='$day_color'>$day</font> <br>";
//}

echo "<div align=right><A HREF='write.php?$href&mode=write&subject=$view_date' onfocus=blur()><font  color='$day_color'>$day</font></a>&nbsp;</div>";


$query="select * from zetyx_board_$id where subject='$view_date'   order by reg_date desc";
$result=mysql_query($query, $connect);

	while($data=mysql_fetch_array($result)) 
	{ 

	    $query="select name from zetyx_board_category_$id where no='$data[category]'"; //카테고리이름가져오기
		$result1=mysql_query($query, $connect);
		$data_2=mysql_fetch_array($result1);
		$category_name = stripslashes($data_2[0]);

		$popup_subject=str_replace("\r\n","&lt;br&gt;",$data[sitelink1]);
		$popup_subject=str_replace("\'","",$popup_subject);
		$popup_subject=str_replace("\"","&quot;",$popup_subject);


		$popup_text=str_replace("\r\n","&lt;br&gt;",$data[memo]);
		$popup_text=str_replace("\'","",$popup_text);
		$popup_text=str_replace("\"","&quot;",$popup_text);


	//------관리자가 아닐때 비밀글 내용대신 다른거 출력----
		if(!$is_admin) { 
			if($data[is_secret]==1) {
				$popup_subject="비밀글"; // 원하는 내용쓰세요
				$popup_text="^^;";      // 원하는 내용쓰세요
			}
		}
	//-----------------------------------------------

		//--코멘트 갯수 가져오기
		$comment = $data[total_comment];
		if (!$comment==0) {
		$comment = "<font size=1>[".$comment."]</font>";
		}else{
		$comment ="";
		}


?>

<!--내용보이는 팝업 ---->
	<span style="cursor:hand" onMouseover="short_msg_show('<?=$popup_subject?>','<?=$category_name?>','<?=$popup_text?>')" onMouseout="short_msg_hide()">
<!--내용보이는 팝업 끝 ---->

<!--카테고리앞 이미지   아이콘 필요없다하시면 여기 삭제 -->
	<img src="<?=$dir?>/img/<?=$data[category]?>.gif">

<?
		echo ("<A HREF='view.php?$href&no=$data[no]' onfocus=blur() ><font color='$day_color'>$category_name$comment </font></a></span> <br>" ); 

	}


echo "</td>";


//================내용보이는곳  끝==================================


	if($count==7 && $day == $total_day ){ //마지막주의 경우
		echo"</tr>";
	}	
	elseif($count==7){ //토요일이 되면 줄바꾸기 위한 <tr>태그 삽입을 위한 식
		echo "</tr><tr>";
		$count=0;
	}

}




//선택한 월의 마지막날 이후의 빈테이블 삽입
for($day++; $total_day < $day && $count<7; ){
		echo "
	<td height='$td_height' width='$td_width'>&nbsp;</td>";
		$count++;
}


echo "</table>";



?>


