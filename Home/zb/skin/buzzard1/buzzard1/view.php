


	

<table width='<?=$width?>' border=0 cellspacing=0 cellpadding=0  bordercolorlight=#FF3F9F bordercolordark=#FFFFFF>
<tr height=23>
	<td>
		<table border="0" cellpadding="0" cellspacing="0" width="100%">
		    <tr>
			<td bgcolor="#FFEBCA" HEIGHT="15" colspan=2></td>
		    </tr>
		    <tr>
				<td width="50" align="right" height="30"><font size="2"><b>날 짜 : </b></font> </td><td><font size="2"><?=$subject?></font>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>읽음 : </b><?=$hit?></td>
		    </tr>

<?=$hide_sitelink1_start?>
		    <tr>
				<td width="50" align="right" height="30"><font size="2"><b>제 목 : </b></font> </td><td><font size="2"><?=$sitelink1?></font></td>
		    </tr>
<?=$hide_sitelink1_end?>

		    <tr>
			<td bgcolor="#FFEBCA" HEIGHT="2" colspan=2></td>
		    </tr>
		</table>
	</td>
</tr>

</table>

<?=$hide_download1_start?>
	<table border="0" cellpadding="0" cellspacing="0" width=<?=$width?>>
    <tr height=23>
		<td align=right width=70 background=<?=$dir?>/img/background.gif><img src=<?=$dir?>/img/file_1.gif border=0>&nbsp;&nbsp;</td>
		<td ><img src=images/t.gif height=3><br>&nbsp;&nbsp; <font class=thm8><?=$a_file_link1?><?=$file_name1?> (<?=$file_size1?>)</a> &nbsp; <font style=font-family:matchworks,tahoma;font-size:7pt>Download : <b><?=$file_download1?></b></font></font></td>
	</tr>
	<tr><td bgcolor=#FFEBCA height=1 colspan=2><img src=images/t.gif height=1></td></tr>
	</table>
<?=$hide_download1_end?>


<?=$hide_download2_start?>
	<table border="0" cellpadding="0" cellspacing="0" width=<?=$width?>>
	<tr height=23>
		<td align=right width=70 background=<?=$dir?>/img/background.gif><img src=<?=$dir?>/img/file_2.gif border=0>&nbsp;&nbsp;</td>
		<td ><img src=images/t.gif height=3><br>&nbsp;&nbsp; <font class=thm8><?=$a_file_link2?><?=$file_name2?> (<?=$file_size2?>)</a> &nbsp; <font style=font-family:matchworks,tahoma;font-size:7pt>Download : <b><?=$file_download2?></b></font></font></td>
	</tr>
	<tr><td bgcolor=#FFEBCA height=1 colspan=2><img src=images/t.gif height=1></td></tr>
	</table>

<?=$hide_download2_end?>




<?=$hide_sitelink2_start?>
	<table border="0" cellpadding="0" cellspacing="0" width=<?=$width?>>
	<tr height=23>
		<td align=right width=70 background=<?=$dir?>/img/background.gif><img src=<?=$dir?>/img/link_1.gif border=0>&nbsp;&nbsp;</td>
		<td ><img src=images/t.gif height=3><br>&nbsp;&nbsp; <font class=thm8><?=$sitelink2?></font></td>
	</tr>
	<tr><td bgcolor=#FFEBCA height=1 colspan=2><img src=images/t.gif height=1></td></tr>
	</table>

<?=$hide_sitelink2_end?>

<table border=0 cellspacing=0 cellpadding=0 width=<?=$width?>>
<tr>
	<td style='word-break:break-all;padding:10px;' bgcolor=#FFFFFF height=120 valign=top>
		 <span style=line-height:150%>
		 <?=$memo?> 
		 </span>
	 </td>
 </tr>
 <tr>
	 <td height="30" valign="middle"><div align=right style=font-family:Tahoma;font-size:7pt;><?=$ip?></div></td>
</tr>
</table>


<table width='<?=$width?>' border=0 cellspacing=0 cellpadding=0  bordercolorlight=#FF3F9F bordercolordark=#FFFFFF>
    <tr>
		<td bgcolor="#FFEBCA" HEIGHT="2" ></td>
	</tr>
</table>



<!-- 간단한 답글 시작하는 부분 -->
<?=$hide_comment_start?> 
