<script>
var wx;
var wy;
function getIt() 
{
	wx = window.event.clientX; 
	wy = window.event.clientY;
}

function init() 
{
	document.onmousemove = getIt;
}

function short_msg_show(pop_subject,pop_category_name,pop_content) 
{
	idw = showmsg.style.pixelWidth;
	clw = document.body.clientWidth;
	idw = clw - idw - 10;
	showmsg.style.pixelLeft = document.body.scrollLeft + wx - 20 + '';
	showmsg.style.pixelTop = document.body.scrollTop + wy + 20 + '';

	if (showmsg.style.pixelLeft > idw)
		showmsg.style.pixelLeft = idw;
		sp_subject.innerHTML = pop_subject;
		sp_category_name.innerHTML = pop_category_name;
		sp_content.innerHTML = pop_content;
		showmsg.style.visibility = "visible";
}

function short_msg_hide()
{
	showmsg.style.visibility = "hidden";
}

window.onload = init;
</script>



<?



	//테이블 테두리 칼라
	$bordercolordark="#ffffff";
	$bordercolorlight="#c0c0c0";

	//테이블 크기
	$width = "440";  //list 테이블크기

    $td_width ="14%";
	$td_height_top="20";
	$td_height="45";


	//오늘날짜 색
	$today_color="blue";
	$today_out_color="#F3F4FC";
	$today_over_color="#EDE7EA";

	//일요일 색
	$sun_color="red";
	$sun_bgcolor="#FFEBCA";
	$sun_out_color="#FCFBF3";
	$sun_over_color="#F6F0F3";

	//토요일 색
	$sat_color="#A6A6A9";
	$sat_bgcolor="#FFEBCA";
	$sat_out_color="#FCFBF3";
	$sat_over_color="#F6F0F3";

	//나머지 날짜 색
	$else_color="black";
	$else_bgcolor="#FFEBCA";
	$else_out_color="#FCFBF3";
	$else_over_color="#F6F0F3";
	

	//카테고리 색
	$category_color="navy";

	// 내용출력 생략 글길이 
	//$max = 44;                




//한달의 총 날짜 계산 함수
function Month_Day($i_month,$i_year){
	$day=1;
	while(checkdate($i_month,$day,$i_year)){
		$day++;
	}
		$day--;
		return $day;
}



//오늘 날짜를 년월일별로 구하기
$today=date("Ymd");
$today_year=date("Y");
$today_month=date("m");
$today_day=date("d");

//month와 year의 변수값이 지정되어있지 않으면 오늘로 지정.
if(!$year)$year=$today_year;
if(!$month)$month=(int)$today_month;


//선택한 월의 총 일수를 구함.
$total_day=Month_Day($month,$year);

//선택한 월의 1일의 요일을 구함. 일요일은 0.
$first=date(w,mktime(0,0,0,$month,1,$year));


//==============지난달과 다음달을 보는 루틴===============//
$year_p=$year-1;
$year_n=$year+1;
if($month==1){
	$year_prev=$year_p;
	$year_next=$year;
	$month_prev=12;
	$month_next=$month+1;
}
if($month==12){
	$year_prev=$year;
	$year_next=$year_n;
	$month_prev=$month-1;
	$month_next=1;
}
if($month!=1 && $month!=12){
	$year_prev=$year;
	$year_next=$year;
	$month_prev=$month-1;
	$month_next=$month+1;
}

?>


