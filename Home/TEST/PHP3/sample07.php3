<? 

function calendar($s_month, $s_year)
{
 $len_month = strlen($s_month);
 $len_year = strlen($s_year);
 
 $i_month = (int)($s_month);
 $i_year = (int)($s_year);
 
 //check input
 if($len_month == 0 || $len_year == 0 || $i_month < 1 || $i_month > 12){
  echo ("<script>
                  window.alert('입력이 잘못되었습니다. 다시 확인하여 주십시요.')
                  history.go(-1)
                 </script> "); 
  exit;
 }
 
 $count = 0;
 $is_today = false;
 $here = -1;     //오늘일 경우를 대비해서...
 $str_temp_date = date("Y m d");
 $str_today = $str_temp_date;   //오늘의 날짜...
 $array_today = explode(" ", $str_temp_date);
 
 $array_first_date = explode(" ", $str_temp_date);
 $array_first_date[2] = "01";
 $str_first_date = $array_first_date[0] . " " . $array_first_date[1] . " " . $array_first_date[2]; //그달의 첫번째 날
 
 $m_days[0] = 31; $m_name[0] = "JANUARY";        $m_weekand[0] = "Sunday";
 $m_days[1] = 28; $m_name[1] = "FEBRUARY";  $m_weekand[1] = "Monday";
 $m_days[2] = 31; $m_name[2] = "MARCH";   $m_weekand[2] = "Tuesday";
 $m_days[3] = 30; $m_name[3] = "APRIL";   $m_weekand[3] = "Wednesday";
 $m_days[4] = 31; $m_name[4] = "MAY";   $m_weekand[4] = "Thursday";
 $m_days[5] = 30; $m_name[5] = "JUNE";   $m_weekand[5] = "Friday";
 $m_days[6] = 31; $m_name[6] = "JULY";   $m_weekand[6] = "Saturday";
 $m_days[7] = 31; $m_name[7] = "AUGUST";
 $m_days[8] = 30; $m_name[8] = "SEPTEMBER";
 $m_days[9] = 31; $m_name[9] = "OCTOBER";
 $m_days[10] = 30; $m_name[10] = "NOVEMBER";
 $m_days[11] = 31; $m_name[11] = "DECEMBER";
 
//윤년 확인
 if( $i_month == 2 ) 
  if(( $i_year % 4 ) == 0 && ( $i_year % 100 ) != 0 || ($i_year % 400) != 0 ) 
   $m_days[1] = 29;
   
 $real_m_days = $m_days[ $i_month - 1 ];
 $first_day_yoil = date("l", mktime(0,0,0,$i_month , 1, $i_year));
 
 $month_count =  $m_name[$i_month - 1];
 
 echo ("<html><head><title>달력</title></head>");
 echo ("<body>");
 echo ("<center><table width=500 height=250 border=1>");
 echo ("<tr><td colspan=7 align=center><b><font color=green>  $i_year </font> 년 <font color=green> $i_month</font>");
 echo ("<font color=blue> $month_count  </font></b> <br></td></tr>");
 echo ("<tr align=center><td><font color=red>일 Sun</font></td><td>월 Mon</td><td>화 Tue</td><td>수 Wed</td><td>목 Thur</td><td>금 Fri</td><td>토 Sat</td>");
 
 echo ("</tr><tr>");
 
 for($i = 0; $i < 7; $i++) {
  if( $m_weekand[$i] != $first_day_yoil ) {
   echo ("<td></td>");
   $count++;
  }else{
   break;
  } 
 }
 
 for($i=1; $i <= $real_m_days; $i++) {
  echo ("<td align=center>");
  if($is_today == true && here == i)
   echo ("<font color=magenta>$i<font size=-1>오늘</font></font>");
  else if($count == 0)
   echo ("<font color=red>$i</font>");
  else
   echo ("$i");
  
  echo ("</td>");
  $count++;
  
  if($count == 7) {
   echo ("</tr><tr>");
   $count = 0;
  }
 }
 
 echo ("</table><br><br>");
 
}
 

if( $mode == "new" ) {
 calendar($month,$year);
}else{
 $today_date = date("Y m");
 $array_today_date = explode(" ", $today_date); 
 calendar($array_today_date[1], $array_today_date[0]);
}
 

echo ("
<font size=+1> <font color = RED> 연도</font>와 <font color = RED>월</font>을 입력하세요.</font>
<form action='sample07.php3?mode=new' method=post>
 <input type=text NAME=year SIZE=4>년
 <input type=text NAME=month SIZE=2>월
 <input type=submit value=' 입  력 '>
 <br><hr size=3><br>
</form>");
 
?>
 
 
 
</body></html>
