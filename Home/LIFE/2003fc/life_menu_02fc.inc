
		<SCRIPT language="JavaScript">
			<!--
			function OnMenu(currentMenu)
			{
				for( i = 1; i <= 5; i++)
				{
					menu = eval("document.all.menu" + i + ".style");
					menu.visibility = "hidden";
				}
				menu = eval("document.all." + currentMenu + ".style");
				menu.visibility = "Visible";
				if(currentMenu == "menu3") 
					{
					menu.pixelLeft = event.clientX - 250;
					}
				else {if(currentMenu == "menu4")
					{
					menu.pixelLeft = event.clientX - 280;
					} 
				else    {
					menu.pixelLeft = event.clientX - 100;							 }}
			}
			function MouseLocationCheck(e)
			{
				yLocation = window.event.y;
				if(yLocation > 89)
				{
					for( i = 1; i <= 5; i++)
					{
						menu = eval("document.all.menu" + i + ".style");
						menu.visibility = "hidden";
					}
				}
			}
			document.onmousemove = MouseLocationCheck;
			//-->
		</SCRIPT>
		<STYLE>
			<!--
			A.mainmenu
			{
				color : "#000099";
				text-decoration:none;
				font:Verdana, Arial, Helvetica, sans-serif;
				font-weight:none;
			}
			A.submenu
			{
				color:"#4444ee";
				font:12px;
				text-decoration:none;
			}
			A:Hover
			{
				color:"#FF0000";
				text-decoration:none;
			}
			//-->
		</STYLE>
	</HEAD>
	<BODY>
	
	<table align=center>
<tr><td bgcolor=#ddeeff>
	
		<CENTER>
<img src="2002fc_title.jpg">

<table border=1 bgcolor="#DDDD99" cellspacing=1 cellpadding=2 bordercolor="#ffffff" bordercolordark="#ffffff" bordercolorlight="#ffffff">
<tr align=center><td width=130>
		<A HREF = "../../mainmn.html" target="_top" CLASS = "mainmenu" onMouseOver = "OnMenu('menu1')">
			Back to Main</A>
		<DIV ID = "menu1" STYLE = "position:absolute; visibility:hidden; top:30">
			
		</DIV>
</td><td width=130>
		<A HREF = "./life_schedule_02fc.html" CLASS = "mainmenu" onMouseOver = "OnMenu('menu2')">
			강의 일정</A>
		<DIV ID = "menu2" STYLE = "position:absolute; visibility:hidden; top:42">

		</DIV>
</td><td width=130>
		<A HREF = "#imsi" class = "mainmenu" onMouseOver = "OnMenu('menu3')">
			강의 요약</A>
		<DIV ID = "menu3" STYLE = "position:absolute; visibility:hidden; top:70">
			<TABLE BORDER = "1" CELLPADDING = "1" CELLSPACING = "1"
				BGCOLOR = "#dddddd" width=680>
				<TR align=center>
				<TD><A HREF = "http://www.earthlove.co.kr/life/inst/inst0.html" target="main" CLASS = "submenu">
					생물학<font size="1">의 변화</font></A></TD>
				<TD><A HREF = "http://www.earthlove.co.kr/life/inst/inst1.html" target="main" CLASS = "submenu">
					탄생과 진화</font></A></TD>					
				<TD><A HREF = "http://www.earthlove.co.kr/life/summer/2ndday.html" target="main" CLASS = "submenu">
					세포/생물분류</A></TD>
				<TD><A HREF = "http://www.earthlove.co.kr/life/2001f/animal/animal_kingdom.html" target="main" CLASS = "submenu">
					동물분류</A></TD>	
				<TD><A HREF = "http://www.earthlove.co.kr/life/burgess/camb_frame.html" target="main" CLASS = "submenu">
					캠브리아기</A></TD>					
				<TD><A HREF = "http://www.earthlove.co.kr/life/summer/5thday.html"  target="main" CLASS = "submenu">
					유전자</A></TD>
				<TD><A HREF = "http://www.earthlove.co.kr/life/w2000/inst/cancer.html"  target="main" CLASS = "submenu">
					암(Cancer)</A></TD>
				<TD><A HREF = "http://www.earthlove.co.kr/life/w2000/inst/aging.html"  target="main" CLASS = "submenu">
					&nbsp;노&nbsp;&nbsp;화&nbsp;</A></TD>
				<TD><A HREF = "http://www.earthlove.co.kr/life/w2000/inst/gene_application.html"  target="main" CLASS = "submenu">
					<font size=1>생명공학</font> 응용</A></TD>
				<TD><A HREF = "http://www.earthlove.co.kr/life/summer/14thday.html"  target="main" CLASS = "submenu">
					생명복제</A></TD>
				<TD><A HREF = "http://www.earthlove.co.kr/life/w2000/inst/forensic.html"  target="main" CLASS = "submenu">
					법의학</A></TD></TR>
			</TABLE>
		</DIV>
</td><td width=130>
		<A HREF = "#imsi" class = "mainmenu" onMouseOver = "OnMenu('menu4')">
			자료 링크</A>
		<DIV ID = "menu4" STYLE = "position:absolute; visibility:hidden; top:70">
			<TABLE BORDER = "1" CELLPADDING = "1" CELLSPACING = "1"
				BGCOLOR = "#dddddd" width=580>
				<TR align=center><TD width=80><A HREF = "../video/video0.html" target="main" CLASS = "submenu">
					<font size=1>비디오</font> 탄생</A></TD>
				<TD width=90><A HREF = "../w2000/links/aging_v.html" target="main" CLASS = "submenu">
					<font size=1>비디오</font> 노화</A></TD>
				<TD width=90><A HREF = "../../bionind/kbssp1.html"  target="main" CLASS = "submenu">
					<font size=1>비디오</font> GMO</A></TD>

				<TD width=110><A HREF = "../video/micro_oun_1.html"  target="main" CLASS = "submenu" title="OUN 미생물과 인류 1, 2편">
					<font size=1>비디오</font>미생물</A></TD>

				<TD width=70><A HREF = "http://www.earthlove.co.kr/life/w2000/links/dolly/dolly_clone.html"  target="main" title="Newton 과학지에 실린 클론 양 돌리" CLASS = "submenu">
					복제 양</A></TD>

				<TD width=90><A HREF = "http://www.earthlove.co.kr/life/w2000/links/aging_l.html"  target="main" title="Newton 과학지에 실린 유전자가 해명하는 삶과 죽음" CLASS = "submenu">
					노화<font size=1>뉴턴잡지</font></A></TD>
				<TD width=80><A HREF = "http://www.earthlove.co.kr/bionind/insulin/dm22inh.html"  target="main" CLASS = "submenu">
Insulin 발견		</A></TD>

				<TD width=85><A HREF = "http://www.earthlove.co.kr/life/biologist/DNA/do53dn.html"  target="main" CLASS = "submenu">
					DNA<font size=1>구조발견</font></A></TD></TR>
			</TABLE>			
		</DIV>
</td><td width=130>
		<A HREF = "#imsi" class = "mainmenu" onMouseOver = "OnMenu('menu5')">
			게 시 판</A>
		<DIV ID = "menu5" STYLE = "position:absolute; visibility:hidden; top:70">
			<TABLE width=160 BORDER = "1" CELLPADDING = "1" CELLSPACING = "1"
				BGCOLOR = "#dddddd">
				<TR align=center><TD><A HREF = "life_bbs_02fc.html" CLASS = "submenu">
					알 림 판</A></TD>

				<TD><A HREF = "life_qna_02fc.html" CLASS = "submenu">
					Q & A</A></TD>
</TR>
			</TABLE>
		</DIV>

<td width=80>
		<A HREF = "../../urecord/login.html?code=iu01wm" target="main" CLASS = "mainmenu">
			평  가</A>
		</td>

</td></tr>
</table>

		</CENTER>

