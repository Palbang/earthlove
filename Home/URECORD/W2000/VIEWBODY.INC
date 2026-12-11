<?

include "header.inc";
?>

<body bgColor="<?echo("$BG_COLOR")?>">

<?
########## 데이터베이스에 연결한다. ###########
include "dbconn.inc";

########## 선택한 게시물의 입력값을 뽑아낸다. ##########
$query = "SELECT id, div, name, dept, email,homepage, absent, midexam, rmidexam, finalexam, rfinalexam, final_eval FROM $code WHERE name = '$name'";
$result = mysql_query($query);
if(!$result) {
   error("QUERY_ERROR");
   exit;
}
$row = mysql_fetch_array($result);

$my_id = $row["id"];
$my_div = $row["div"];
$my_name = $row["name"];
$my_dept = $row["dept"];
$my_email = $row["email"];	
$my_homepage = $row["homepage"];
$my_absent = $row["absent"];
$my_midexam = $row["midexam"];
$my_late = $row["rmidexam"];
$my_finalexam = $row["finalexam"];
$my_subject=$row["rfinalexam"];
$my_total=$row["final_eval"];

$my_rtotal = (10-$my_absent - $my_late*0.3)*1.5 + $my_midexam*40/58 + ($my_finalexam*3 + $my_subject)*45/93;
$my_rtotal=round($my_rtotal*100)/100;

	if ($my_total >= 95) { $score="A+"; }
	elseif ($my_total >= 90) { $score="A"; }
	elseif ($my_total >= 85) { $score="B+"; }
	elseif ($my_total >= 80) { $score="B"; }
	elseif ($my_total >= 75) { $score="C+"; }
	elseif ($my_total >= 70) { $score="C"; }
	elseif ($my_total >= 65) { $score="D+"; }
	elseif ($my_total >= 60) { $score="D"; }
	else $score="F";

//$query = "select avg(midexam) from $code"; 
//$reult = mysql_query($query);
//$row = mysql_fetch_array;
//$ave_all =$row["midexam"];
//$ave_all = $query;
########## 원칙상 제목에는 HTML 태그를 허용하지 않는다. ##########
$my_subject = htmlspecialchars($my_subject);


?>

<p>
<center>
<font size=5><?echo"$coll_name";?></font>
</center>
<p>

<table width=650 border=0 cellpadding=1 cellspacing="0" align="center">
<tr>
   <td bgColor="<?echo("$VW_FRAME_BG")?>">

<table width=648 border=0 cellpadding=5 cellspacing="1" align="center">
<tr>
   <td width="25%" align="center" bgColor="<?echo($VW_TH_COLOR)?>"><font color="<?echo("$VW_BODY_TITLE")?>" size="2">학 번</font></td>   
   <td bgColor="<?echo($VW_TD_COLOR)?>"><font size="2"><?echo("$my_id")?></font></td>
</tr>	
<tr>
   <td width="25%" align="center" bgColor="<?echo($VW_TH_COLOR)?>"><font color="<?echo("$VW_BODY_TITLE")?>" size="2">이 름</font></td>	
   <td bgColor="<?echo($VW_TD_COLOR)?>"><font size="2"><?echo("$my_name")?></font></td>   
</tr>
   <td width="25%" align="center" bgColor="<?echo($VW_TH_COLOR)?>"><font color="<?echo("$VW_BODY_TITLE")?>" size="2">학 과</font></td>
   <td bgColor="<?echo($VW_TD_COLOR)?>"><font size="2"><?echo("$my_dept")?></font></td>
</tr>
<tr>
   <td align="center" bgColor="<?echo($VW_TH_COLOR)?>"><font color="<?echo("$VW_BODY_TITLE")?>" size="2">결석 일수</font></font></td>
   <td bgColor="<?echo($VW_TD_COLOR)?>"><font size="2"><?echo("$my_absent")?></font></td>
</tr><tr>
   <td align="center" bgColor="<?echo($VW_TH_COLOR)?>"><font color="<?echo("$VW_BODY_TITLE")?>" size="2">지각 일수</font></font></td>
   <td bgColor="<?echo($VW_TD_COLOR)?>"><font size="2"><?echo("$my_late")?></font></td>
</tr>
<tr>
   <td align="center" bgColor="<?echo($VW_TH_COLOR)?>"><font color="<?echo("$VW_BODY_TITLE")?>" size="2">중간 성적</font></font></td>
   <td bgColor="<?echo($VW_TD_COLOR)?>"><font size="2"><?echo("$my_midexam")?></font></td>
</tr>
<tr>
   <td align="center" bgColor="<?echo($VW_TH_COLOR)?>"><font color="<?echo("$VW_BODY_TITLE")?>" size="2">기말 객관식 문제</font></font></td>
   <td bgColor="<?echo($VW_TD_COLOR)?>"><font size="2"><?echo("$my_finalexam")?>&nbsp;&nbsp;(27 문제 中, 19번 문제 제외하고)</font></td>
</tr>
<tr>
   <td align="center" bgColor="<?echo($VW_TH_COLOR)?>"><font color="<?echo("$VW_BODY_TITLE")?>" size="2">기말 주관식 문제</font></font></td>
   <td bgColor="<?echo($VW_TD_COLOR)?>"><font size="2"><?echo("$my_subject")?> &nbsp;&nbsp;(1문제 3점식 2문제 모두 6점 中)</font></td>
</tr>

<tr>
   <td align="center" bgColor="<?echo($VW_TH_COLOR)?>"><font color="<?echo("$VW_BODY_TITLE")?>" size="2">총 점</font></font></td>
   <td bgColor="<?echo($VW_TD_COLOR)?>"><font size="2"><?echo("$my_rtotal")?> &nbsp;&nbsp;(100 점 만점)</font></td>
</tr>
<tr>
   <td align="center" bgColor="<?echo($VW_TH_COLOR)?>"><font color="<?echo("$VW_BODY_TITLE")?>" size="2">평가 점수</font></font></td>
   <td bgColor="<?echo($VW_TD_COLOR)?>"><font size="2"><?echo("$my_total")?> </font></td>
</tr>
   <td align="center" bgColor="<?echo($VW_TH_COLOR)?>"><font color="<?echo("$VW_BODY_TITLE")?>" size="2">A+ to F</font></font></td>
   <td bgColor="<?echo($VW_TD_COLOR)?>"><font size="2"><?echo("$score")?> &nbsp;&nbsp;(95 이상은 A+, 90 이상 A etc.)</font></td>
</tr>
</table>

</td></tr>
</table>
<p>
<center>

<a href="javascript:history.go(-1)">Return</a>

</body>
</html>
