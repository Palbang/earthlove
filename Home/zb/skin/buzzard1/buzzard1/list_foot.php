<!------달력밑 '오늘' 스케줄 나오는 부분(필요없으시면 이페이지 전체 다 삭제)---------->

<br>

<TABLE cellSpacing=0 cellPadding=10 width='<?=$width ?>' border=0 valign='top'>
<TR>
	<TD width='100%' bgcolor='#f2f2f2'  style='word-break:break-all;'>

	<!-- 본문 시작부분 -->

<?


if(!$want_day)$want_day=(int)$today_day;



$view_date = "$year/$month/$want_day";



	$query="select * from zetyx_board_$id where subject='$view_date'  order by reg_date desc";
	$result=mysql_query($query, $connect);

	if (mysql_num_rows($result)) { //오늘일정 있으면..........

		echo "<b> $today_year 년 $month 월 $want_day 일 </b><br><br> ";

		while($data=mysql_fetch_array($result)) 
		{ 
			//$data=mysql_fetch_array($result);
			//$memo = cut_str($data[memo],$max); //문자열 자르기
		
			$memo=nl2br(stripslashes($data[memo])); // br적용

			$query1="select name from zetyx_board_category_$id where no='$data[category]'"; //카테고리이름가져오기
			$result1=mysql_query($query1, $connect);
			$data_2=mysql_fetch_array($result1);
			$category_name = stripslashes($data_2[0]);


			$list_subject=$data[sitelink1];
			$list_subject=nl2br(stripslashes($list_subject)); // br적용

			$list_text=$memo;


			//------관리자가 아닐때 비밀글 내용대신 다른거 출력----
			if(!$is_admin) { 
				if($data[is_secret]==1) {
					$list_subject="비밀글"; // 원하는 내용쓰세요
					$list_text="^^;"; // 원하는 내용쓰세요
				}
			}
			//-----------------------------------------------


		echo "<img src=$dir/img/$data[category].gif>"; //아이콘 필요없다하시면 여기 삭제

			//$category_name 카테고리 이름값, $list_subject 제목값  $list_text 내용값

			echo "[$category_name]&nbsp; $list_subject <br>$list_text <br> <br>";

		}
	}
	
	else { //오늘 일정없으면 아무것도 출력하지 않음....

	}

mysql_close($connect);
?>


	<!-- 본문 끝부분 -->
      
	</TD>
	</tr>
</TABLE>

<br>
<!------달력밑 오늘 스케줄 나오는 부분 끝---------->
