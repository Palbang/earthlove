<HTML><HEAD><TITLE>KNT Main-Index</TITLE>
<META content="text/html; charset=ks_c_5601-1987" http-equiv=Content-Type>
<script>
<!--
function OnMenu(currentMenu)
{
 for(i=1;i<=5;i++)
   {
   menu=eval("document.all.menu"+i+".style");
   menu.visibility="hidden";
   }
   menu=eval("document.all."+currentMenu+".style");
   menu.visibility="visible";
   menu.pixelLeft=60;
}
function MouseLocationCheck(e)
{
   xLocation=window.event.x;
   if(xLocation>150)
 {
   for(i=1;i<=5;i++)
      {
      menu=eval("document.all.menu"+i+".style");
      menu.visibility="hidden";
      }
 }
}
document.onmousemove=MouseLocationCheck;

//-->
</script>

<STYLE type=text/css>
<!--
A:link {
        COLOR: #0000ff; TEXT-DECORATION: none
}
A:visited {
        COLOR: #444444; TEXT-DECORATION: none
}
A:active {
        COLOR: #aa4444; TEXT-DECORATION: none
}
A:hover {
        COLOR: #ff0000; TEXT-DECORATION: underline
}
A.mainmenu
{
        color="#3399ff";
        text-decoration:none;
        font:13px;
        font:Verdana,Arial,Helvetica,sans-serif;
        font-weight:none;
}
A.submenu
{
        color="#0000ff";
        text-decoration:none;
        font:13px;
        font:Verdana,Arial,Helvetica,sans-serif;
        font-weight:none;
}

//-->
</style>

</HEAD>
<BODY bgColor="#ffffff" link="#ffff00">

<TABLE bgColor=#d0d0d0 border=0>
<td valign="top">

<TABLE bgColor=#d0d0d0 border=1>
  <tr><td>
  <img src="Protein.jpg" width="120" >
  </td></tr>
  <TR>
    <TD><font size=2>
      <A href="../mainmn.html">
     <font color="#444444">&nbsp;처음으로</font></A><p>
    </font></td>
  </tr>

  <TR>
    <TD><font size=2>
      <A href="bioinfo_schedule.html">
     <font color="#444444">&nbsp;강의일정</font></A><p>
    </font></td>
  </tr>
  <TR>
    <TD><font size=2>
      <A href="#imsi" onMouseOver="OnMenu('menu1')">
     <font color="#444444">&nbsp;강의요약(1)</font></A><p>
   <DIV ID="menu1" Style="position:absolute; visibility:hidden; top:190">
   <table border=0 bgcolor="#444444" cellpadding=0 width="165">
   <tr><td><a href="bioinfo_1.php" target="_top">
      <font size=2 color="#ffffee">&nbsp;첫날, Overview</font></a></td></tr>
   <tr><td><a href="bioinfo_2.php" target="_top">
      <font size=2 color="#ffffee">&nbsp;두째날, 서열형식</font></a></td></tr>
   <tr><td><a href="bioinfo_3.php" target="_top">
      <font size=2 color="#ffffee">&nbsp;Pairwise Alignment</font></a></td></tr>	  
   <tr><td><a href="bioinfo_3b.html">
      <font size=2 color="#ffffee">&nbsp;Pairwise Alignment(2)</font></a></td></tr>
   <tr><td><a href="bioinfo_4.php" target="_top">
      <font size=2 color="#ffffee">&nbsp;다중정렬 개념</font></a></td></tr>
   <tr><td><a href="bioinfo_mid.php" target="_top">
      <font size=2 color="#ffffee">&nbsp;중간정리(CLUSTAL 제외) </font></a></td></tr>
   </table>
  </DIV>
  </font></tr>
  <TR>
    <TD><font size=2>
      <P><A href="#imsi" onMouseOver="OnMenu('menu2')">
     <font color="#444444">&nbsp;강의요약(2)</font></A><p>
   <DIV ID="menu2" Style="position:absolute; visibility:hidden; top:230">
   <table border=0 bgcolor="#444444" cellpadding=0 width="155">
   <tr><td><a href="bioinfo_10.php" target="_top">
      <font size=2 color="#ffffee">&nbsp;ClustalX 돌려보기</font></a></td></tr>
   <tr><td><a href="bioinfo_6.php" target="_top">
      <font size=2 color="#ffffee">&nbsp;계통발생학적 분석</font></a></td></tr>
   <tr><td><a href="bioinfo_9.php" target="_top">
      <font size=2 color="#ffffee">&nbsp;Phylip/Puzzle 돌려보기</font></a></td></tr>
   <tr><td><a href="bioinfo_7.php" target="_top">
      <font size=2 color="#ffffee">&nbsp;DB에서 유사서열 검색</font></a></td></tr>
   <tr><td><a href="bioinfo_8.php" target="_top">
      <font size=2 color="#ffffee">&nbsp;FASTA/BLAST 이해하기</font></a></td></tr>
   <tr><td><a href="bioinfo_11.php" target="_top">
      <font size=2 color="#ffffee">&nbsp;유전자 예측</font></a></td></tr>
   <tr><td><a href="bioinfo_5.php" target="_top">
      <font size=2 color="#ffffee">&nbsp;RNA 이차구조</font></a></td></tr>
   </table>
  </DIV>
  </font></tr>
  <TR>
    <TD><font size=2>
      <P><A href="#imsi" onMouseOver="OnMenu('menu3')">
     <font color="#444444">&nbsp;연결사이트(기관)</font></A><p>
   <DIV ID="menu3" Style="position:absolute; visibility:hidden; top:270">
   <table border=0 bgcolor="#444444" cellpadding=0 width="160">
   <tr><td><a href="http://www.ncbi.nlm.nih.gov" target="_blank">
      <font size=2 color="#ffffee">&nbsp;美, 바이오인포매틱센터</font></a></td></tr>
   <tr><td><a href="http://www.ccbb.re.kr" target=_blank>
      <font size=2 color="#ffffee">&nbsp;KISTI 바이오인포매틱센터</font></a></td></tr>
   <tr><td><a href="http://www.ngri.re.kr/html/kor/index.html" target="_blank">
      <font size=2 color="#ffffee">&nbsp;국립보건원 유전체연구소</font></a></td></tr>
   <tr><td><a href="http://bric.postech.ac.kr/bioinformatics/" target="_blank">
      <font size=2 color="#ffffee">&nbsp;BRIC 생물학연구정보센터</font></a></td></tr>
   <tr><td><a href="http://www.s-star.org" target="_blank">
      <font size=2 color="#ffffee">&nbsp;S-STAR(인터넷 강의)</font></a></td></tr>
   <tr><td><a href="enviro/envisto1.html" target="_blank">
      <font size=2 color="#ffffee">&nbsp;</font></a></td></tr>
   </table>
  </DIV>
  </font></tr>
  <TR>
    <TD><font size=2>
      <P><A href="#imsi" onMouseOver="OnMenu('menu4')">
     <font color="#444444">&nbsp;연결사이트(자료)</font></A><p>
   <DIV ID="menu4" Style="position:absolute; visibility:hidden; top:310">
   <table border=0 bgcolor="#444444" cellpadding=0 width="160">
   <tr><td><a href="bioinfo_links.php" target="_top">
   <font size=2 color="#ffffee">&nbsp;중요 S/W Sites 연결</font></a></td></tr>
   <tr><td><a href="http://www.bioinformaticsonline.org" target="_blank">
      <font size=2 color="#ffffee">&nbsp;생물정보학 David Mount</font></a></td></tr>
   <tr><td><a href="http://www.ensoltek.co.kr/Support/tutorial/BLASTinformation.php" target=_blank>
      <font size=2 color="#ffffee">&nbsp;BLAST 연습(한글번역)</font></a></td></tr>
   <tr><td><a href="http://rulai.cshl.edu/software/index1.htm" target=_blank>
      <font size=2 color="#ffffee">&nbsp;Zhang Lab</font></a></td></tr>

   <tr><td><a href="" target="_blank">
      <font size=2 color="#ffffee">&nbsp;</font></a></td></tr>
   <tr><td><a href="enviro/envisto1.html" target="windowrd">
      <font size=2 color="#ffffee">&nbsp;</font></a></td></tr>

   </table>
  </DIV>
  </font></tr>
  <TR>
    <TD><font size=2>
      <P><A href="#imsi" onMouseOver="OnMenu('menu5')">
     <font color="#444444">&nbsp;이 곳과 통신</font></A><p>
   <DIV ID="menu5" Style="position:absolute; visibility:hidden; top:360">
   <table border=0 bgcolor="#444444" cellpadding=0 width="155">
   <tr><td><a href="bioinfopub.html">
      <font size=2 color="#ffffee">&nbsp;일방통신</font></a></td></tr>
   <tr><td><a href="bioinfoqna.html">
      <font size=2 color="#ffffee">&nbsp;쌍방통신</font></a></td></tr>
   </table>
   </DIV>
  </font></tr>

  <tr>
   <td><font size=2 color="#444444">
    <a href="../urecord/w2002/login.html?code=iu01wm" target="_blank">성적 확인하기</a></font>
   <p>
   </td>
  <tr>
  </table>

</td><td>

  <TABLE bgColor=#dfdfdf border=0>
  <tr><td align="center" height="50">
	<table border=1 width="600" height="50"><td align="center" bgcolor="#444444">
  <font color="#eeee44">초보와 함께하는 </font><font color="#ddddff" size="5">생물자료처리</font>
	</td></table>
  </td></tr>
  <tr><td>