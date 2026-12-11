#!/usr/local/bin/perl

################################################################################
################################################################################
#####
#####				핫카운트Ver 1.0
#####
################################################################################
################################################################################
#####	HOT114.CO.KR 에서 제공하는 카운트 프로그램입니다.
#####	특징
#####		1.깔끔한 디자인.
#####		2.통계 관리 기능.
#####		3.업그레이트 가능
#####		
#####		------------문제점이나 버그가 생긴 점은 아래로 연락 주세요.--------------------
#####		관리자 메일주소	:	hot114@hanmail.net
#####		관리자 홈페이지:	www.hot114.co.kr
#####	
#####		
#####			
################################################################################

require "./cgi-lib.pl";
&ReadParse(*FORM);

print "Content-type: text/html\n\n";

$targetframe = "_self";	#통계가 출력되는 프레임(현제페이지는 self  를 입력)	

$form=$FORM{'command'};
if($form eq 'view'){
	&viewcount_html;
	exit;
	}

&start_html;

#

$menufont ="굴림";

$date = `/bin/date`;
chop ($date);
@datearray=split(/ /,$date);

for($s=0 ; $s <@datearray; $s++){
	if($datearray[$s] =~ /199/ ){
		$dateAA=$datearray[$s];		
		}
	}

($sec, $min, $hour, $day, $mon) = (localtime(time))[0,1,2,3,4];
$mon++;
$current_date = "$dateAA:$mon:$day";

#카운트 화일읽고 파악하기
if(open (LISTFILE,"counter.hot114")){
	#print "읽기 화일 열기 성공<br>\n";
	}else {
		print "읽기 화일을 여는데 실패 하였습니다<br>\n";
		&end_html;
		exit;
		}

@LISTLINES=<LISTFILE>;
$listsize=@LISTLINES;
close(LISTFILE);
	#카운트 화일에 쓰기
	if(open (WRITEFILE,">counter.hot114")){
		#print "쓰기 화일 열기 성공<br>\n";
		}else {
			print "쓰기 화일을 여는데 실패 하였습니다<br>\n";
			&end_html;
			exit;
			}

if($listsize < 1){
	print WRITEFILE ("1\n");
	print WRITEFILE ("$current_date|1|0\n");
	print WRITEFILE ("Program by <a href=http://www.hot114.co.kr>www.hot114.co.kr</a>");
	
	print "(오늘1/전체1)번째 방문을 축하드립니다.\n";
	}else{
		#전체 접속카운트에 1추가

		$all_counter = $LISTLINES[0];
		chop($all_counter);
		$all_counter++;

		print WRITEFILE ("$all_counter\n");
		#print "화일-$all_counter<br>\n";

		#메일 카운트 형식  1998/4/4|접속카운트|가입자수
	
		($f_day,$f_counter,$f_tomem) = split (/\|/,$LISTLINES[1]);
		if($f_day eq $current_date){
			#print "오늘 날짜가 존재합니다. $f_day<br>\n";
			$f_counter++;
			}else{
				#print "새로운 날짜를 등록 합니다. <br>\n";
				print WRITEFILE ("$current_date|1|0\n");
				#print "화일-$current_date|1|0<br>\n";
				}	

print <<__VIEWCOUNT_HTML__;
<center>
<div align="center"><table border="0" cellspacing="0" bgcolor="#1E26C1"  >
<tr>
<td><table width=88 border="0" cellpadding="0" cellspacing="0">
<tr>
<td bgcolor=white valign=center><img src="today.gif" border="0"><font size=2 color=red>$f_counter</font></td>
<td rowspan="2" bgcolor="#1E26C1"><a href=hot114_counter.cgi?command=view target=$targetframe><img src="count.gif" border="0"></a></td>
</tr><tr>
<td bgcolor=white valign=center><img src="total.gif" border="0"><font size=2 color=red>$all_counter</font></td>
</tr></table></td>
</tr></table></div>
</center>

__VIEWCOUNT_HTML__

		$LISTLINES[1] = join("|",$f_day,$f_counter,$f_tomem);

		for($j = 1 ; $j <$listsize ; $j++){
			#print "화일-$LISTLINES[$j]<BR>\n";
			print WRITEFILE ($LISTLINES[$j]);
			}
		}

	close(WRITEFILE);

&end_html;

sub start_html
{
print <<__START_HTML__;

<html>
<head>
<title>핫 카운트 Ver 1.0</title>
</head>
<body bgcolor=white>

__START_HTML__
}

sub end_html
{
print <<__END_HTML__;
</body>
</html>
__END_HTML__
}

sub back_html
{
print <<__BACK_HTML__;


<br><br>
<center><font color=red size=2>아래의 버튼을 누르고 다시 작성 하여 주십시요</font></center>
<form name=kim>
<center><input type=button value="다시 작성" onClick="history.back()"></center>
</form>
__BACK_HTML__
}




sub viewcount_html
{
#카운트 화일읽고 파악하기
if(open (LISTFILE,"counter.hot114")){
	#print "읽기 화일 열기 성공<br>\n";
	}else {
		print "읽기 화일을 여는데 실패 하였습니다<br>\n";
		&end_html;
		exit;
		}

@LISTLINES=<LISTFILE>;
$listsize=@LISTLINES;
close(LISTFILE);

print "<html><body bgcolor=white>\n";
print "전체 접속자수 <font color=red size=4><b>$LISTLINES[0]</b></font> <br>\n";

($tooo,$to,@zero) = split (/\|/,$LISTLINES[1]);
print "오늘 접속자수 <font color=red size=4><b>$to</b></font> <br>\n";
print "<table border=0>\n";
print "<tr><th bgcolor=black><font color=white>날짜</font></td><th bgcolor=black><font color=white>접속자수</font></td></tr>\n";
for($s=2 ; $s < $listsize ; $s++){
	$line = $LISTLINES[$s];
	chop($line);
	($day,$count,$ss) = split (/\|/,$line);


	if($day =~ /hot/){
		print "<tr><td colspan=2 bgcolor=white>$LISTLINES[$s]</td></tr>\n";;
		next;
		}
	$cc = "<font color=green size=1>";
	$fcount = $count;
	for($j =0 ; $count >=0 ;$count-=50){
		$cc = $cc . "■";
		}

	$cc = $cc ."</font>";
	print "<tr><td bgcolor=red><font color=white>$day</font></td><td bgcolor=#dddddd>$cc $fcount</td></tr>\n";

	}

print "<tr><td colspan=2 align=center><form><input type=submit onClick=\"history.back()\" value=뒤로가기></form></td></tr>\n";
print "</table>\n";
print "</body></html>\n";

}