<?php
// Modified by Kwag.
?>

<STYLE type=text/css>BODY {
        }
<htm>BODY {
        }
A:link {
        COLOR: blue; TEXT-DECORATION: none
}
A:visited {
        COLOR: white; TEXT-DECORATION: none
}
A:active {
        COLOR: white; TEXT-DECORATION: none
}
A:hover {
        COLOR: yellow;  TEXT-DECORATION: none
}
</STYLE>  

<?php
include "./connect.inc" ;

if(!$code)
  {
         echo(" <script>
                  window.alert('게시판의 CODE 가 반드시 필요합니다!')
                  history.go(-1)
                 </script>
               "); exit;
       

  }



//  존재하는 게시판인가?

  $que2="select code from bbs_info where code='$code'" ;
  $result2=mysql_query($que2,$connect );
  $bbs_ok = mysql_affected_rows();
 
  if(!$bbs_ok)
    {   echo(" <script>
                  window.alert('게시판이 존재하지 않습니다.  BBS CODE 를 확인하세요')
                  history.go(-1)
                 </script>
               "); exit;
    }
?>


<?php



  //=============  BBS 정보를 가져온다 =================

   $que_bbs="select * from bbs_info where code='$code'" ;
   $result=mysql_query($que_bbs,$connect );
   $bbs=mysql_fetch_array($result);


if($bbs[use_auth] && !isset($PHP_AUTH_USER)) // 유저인증을 사용하는 BBS 며 인증이 안된 경우
{ 
 echo("  <meta http-equiv='Refresh' content='0; URL=./auboard.php3?code=$code'>  ");
 exit ;
}


$bbs[head] = stripslashes($bbs[head]);
$bbs[foot] = stripslashes($bbs[foot]);
echo("$bbs[head]
<BR>
<center>");



   $scale=$bbs[scale]; // 1페이지당 자료수

  $page_scale=$bbs[page_scale]; // 1화면당 페이지수



  if(!$start){ $start= 0 ;}

  $page=  floor($start/($scale*$page_scale)) ;


//==============오늘의 게시물 ==============

  $que2="select id from $code where DATE_FORMAT(reg_date,'%y-%c-%e')=curdate()" ;

  $result2=mysql_query($que2,$connect );

  $today_no = mysql_affected_rows();


//==============전체 게시물 ==============


if($mode=='search')  //검색모드
  {

     if($field=='count')  //카운터 검색 모드
          {
         $que1="select id, title,name,DATE_FORMAT(reg_date,'%y-%c-%e'),(UNIX_TIMESTAMP(now())-UNIX_TIMESTAMP(reg_date))/3600 ,count,mail, depth,user_file from $code where         $field >= $s_que order by pos " ;
      }
    else
      {
                 $que1="select id, replace(title, '$s_que', '<b><FONT SIZE=2 COLOR=#F7E671>$s_que</FONT></b>') as title,name,DATE_FORMAT(reg_date,'%y-%c-%e') ,(UNIX_TIMESTAMP(now())-UNIX_TIMESTAMP(reg_date))/3600,count,mail, depth ,user_file from $code               where $field like '%$s_que%' order by pos " ;
      }

   }
else
   {
 $que1="select id, title,name,DATE_FORMAT(reg_date,'%y-%c-%e'),(UNIX_TIMESTAMP(now())-UNIX_TIMESTAMP(reg_date))/3600 ,count,mail, depth , user_file from $code where DATE_FORMAT(reg_date,'%y-%c-%e')>='$ddate' order by pos " ;      
}    	
//  echo $que1 ;

  $result=mysql_query($que1,$connect );

  $total = mysql_affected_rows();



  

  $last=floor($total/$scale);  // 화면하단 [1] [2] ..  마지막번호
  


//============= 게시물 목록 테이블  머리글 표시 ======================

echo(" 
<TABLE bgcolor='#ddffdd' border='0' cellpadding='2' cellspacing='1' width=90%>

<tr>

<td>");

echo("&nbsp;</td>

<td colspan=2 align=center></td> <td colspan=2 align=right><font size=-1> ");

if($mode=='search')
 {echo(" 검색결과 : $total 건 ");
 }
else
 {
   echo("오늘 <b>$today_no</b> / 전체 $total");
 }
echo("</font> </td></tr>




<TR bgcolor='#5485B6'>
<TD width='60' ><P align='center'><FONT face='굴림' size='2' color='#DCE8F3'>Date</FONT></TD>
<TD width='320'><P align='center'><FONT face='굴림' size='2' color='#DCE8F3'>TITLE</FONT></TD>

</TR>
");





  

if($start)
  {  $n=$total-$start;
  }
else
  {  $n=$total;
  }

for($i=$start ; $i< $start+$scale ; $i++)  //  start 에서 scale 까지 만

 {

   if($i< $total ) // 전체 자료 개수까지만 출력 

   { 

     mysql_data_seek($result,$i);

     $row=mysql_fetch_array($result);
   
$nocolor='#000000'; $namecolor="#000000";

     echo("

	<TR>
	<TD height='20'><P align='center'><FONT size='2' color=$nocolor>$n</FONT></TD>

	<TD align='left' height='20'><P>");





// ------------------------------------------


$title_sta = htmlspecialchars($row[title]); 
$title_sta = ereg_replace( "'", "＇", $title_sta );

$titlcolor='#0000dd';


echo("<A href=\"javascript:open.window('./view_new.php3?id=$row[id]&code=$code&start=$start', '', 'menubar=no')\" ><FONT size='2' color=$titlcolor>$row[title]");



	
   }

}

echo("</TABLE>");


if($total > $scale)    //  검색 결과가 페이지 당 출력수 보다 크면 

  { 

       if( $start+1 >  $scale*$page_scale )
       { $pre_start= $start-$scale ;
        echo("<a href='$PHP_SELF?start=$pre_start&code=$code&mode=$mode&field=$field&s_que=$s_que'>◀</a>");
       }



     for($vj=0; $vj < $page_scale ; $vj++)
       {
    
        $ln = ($page * $page_scale + $vj)*$scale ;
        $vk= $page * $page_scale + $vj+1 ;

	$page_no = '#0000ff';

        if($ln<$total)
          {  

            if($ln!=$start)
            {

               echo("<a href='$PHP_SELF?start=$ln&mode=$mode&field=$field&s_que=$s_que&code=$code'><font size=2 color=$page_no>[$vk]</a></font>");  
           
         

            }
           else
            { 
                   echo("<font size=2 color=#FDFFEE>&nbsp;<b>$vk</b>&nbsp;</font>");  

            }




          }
      
       }
       

        
       if($total > (($page+1)*$scale*$page_scale) )
       { $n_start=($page+1)*$scale*$page_scale ;
        echo("<a href='$PHP_SELF?start=$n_start&code=$code&mode=$mode&field=$field&s_que=$s_que'>▶</a>");
       }

} 






$p_p=$start- $scale ;
$n_p=$start+ $scale ;



	


echo("<br><p>");
if($p_p>=0 && !$mode)
    { echo("<a href='$PHP_SELF?start=$p_p&code=$code'><img src='./img/p-doc2.gif' border=0 alt='이전 페이지'></a> ");
    }

if ($code == sjdown){$home = "http://sj.speed.co.kr"; echo (" <a href=$home target='_top'><img src='./img/home.gif' height=30
 border=0 alt='집으로'></a>");
}elseif($code == sydasima) {$home = "http://www.sydasima.co.kr";}
else {$home="http://knt.speed.co.kr";}  

echo(" <a href=$PHP_SELF?code=$code><img src='./img/list.gif' border=0 alt='목록 보기'></a>  
               <a href=./new_c.php3?code=$code><img src='./img/write.gif' border=0 alt='새글 쓰기'></a>
               <a href=./admin.php3?code=$code><img src='./img/admin.gif' border=0 alt='게시판 관리'></a>
        ");


if($n_p<$total && !$mode)
     { echo("<a href='$PHP_SELF?start=$n_p&code=$code'><img src='./img/n-doc2.gif' border=0 alt='다음 페이지'></a>");
     }
    
     
     echo("$bbs[foot]");

?>




</center>
</body>
</HTML>
