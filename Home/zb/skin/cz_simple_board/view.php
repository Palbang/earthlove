<table border=0 cellspacing=0 cellpadding=0 width=<?=$width?>>
<tr>
   <td colspan=2>
     <table width=100% border=0 cellspacing=0 cellpadding=0>
     <tr align=center>
          <td><table border=0 cellspacing=0 cellpadding=0 width=100%>
	<tr>
		<td height=2></td>
	</tr>
	<tr>
		<td height=1 bgcolor=#e5e5e5></td>
	</tr>
<tr><td height=2></td></tr>
	</table></td>
		</tr></table>
   </td>
</tr>


<tr height=20>
 <td width=50 style='font-size:7pt;' align=right><font face=tahoma>
  Name ㅣ
 </td>
 <td align=left class=thm9>&nbsp;&nbsp;<?=$face_image?><?=$name?>&nbsp;<? if($data[email]) { ?> <font style=font-size:9pt;font-family:tahoma;font-weight:normal>[<a href=mailto:<?=$data[email]?>><?=$data[email]?></a>]</font><? } ?></td>
</tr>

<?=$hide_homepage_start?>
<tr height=20>
 <td width=50 style='font-size:7pt;' align=right><font face=tahoma>
  Home ㅣ
 </td>
 <td ><font class=thm7>&nbsp;&nbsp;<?=$homepage?></font></td>
</tr>
<?=$hide_homepage_end?>

<?=$hide_download1_start?>
<tr height=20>
 <td width=50 style='font-size:7pt;' align=right><font face=tahoma>
  &nbsp;&nbsp;&nbsp;File1 ㅣ
 </td>
 <td ><font class=thm7>&nbsp;&nbsp;<font class=thm9><?=$a_file_link1?><?=$file_name1?> (<?=$file_size1?>)</a> &nbsp; <font class=thm7>Download : <b><?=$file_download1?></b></font></font></td>
</tr>
<?=$hide_download1_end?>


<?=$hide_download2_start?>
<tr height=20>
 <td width=50 style='font-size:7pt;' align=right><font face=tahoma>
  &nbsp;&nbsp;&nbsp;File2 ㅣ</td>

 <td><font class=thm7>&nbsp;&nbsp;<font class=thm9><?=$a_file_link2?><?=$file_name2?> (<?=$file_size2?>)</a> &nbsp; <font class=thm7>Download : <b><?=$file_download2?></b></font></font></td>
</tr>
<?=$hide_download2_end?>

<?=$hide_sitelink1_start?>
<tr height=20>
 <td width=50 style='font-size:7pt;' align=right><font face=tahoma>
  &nbsp;&nbsp;&nbsp;Link1 ㅣ
 </td>
 <td>&nbsp;&nbsp;<font class=thm7><?=$sitelink1?></font></td>
</tr>
<?=$hide_sitelink1_end?>

<?=$hide_sitelink2_start?>
<tr height=20>
 <td width=50 style='font-size:7pt;' align=right><font face=tahoma>
  &nbsp;&nbsp;&nbsp;Link2 ㅣ
 </td>
 <td>&nbsp;&nbsp;<font class=thm7><?=$sitelink2?></font></td>
</tr>
<?=$hide_sitelink2_end?>

<tr height=20>
<td width=50 style='font-size:7pt;' align=right><font face=tahoma>
  &nbsp;&nbsp;&nbsp;Title ㅣ
 </td>
  <td><font class=thm7>&nbsp;&nbsp;<font class=thm9><?=$subject?></td>
</tr>
<tr><td height=1 colspan=2 bgcolor="#e5e5e5"></td>
</tr>
</table>


<table border=0 cellspacing=0 cellpadding=0 width=<?=$width?>>
<tr><td height=2></td>
</tr>
<tr>
<td align=right><font class=thm8><?=$a_modify?>Modify</a>
<?=$a_delete?>Delete</a></td></tr>
<tr>
 <td style='word-break:break-all;padding:10px;' height=100 valign=top>
     <span style=line-height:160%>
     <?=$upload_image1?><br>
     <?=$upload_image2?>
     <?=$memo?>
     <br>
     <div align=right style=font-family:Tahoma;font-size:7pt;><?=$ip?></div>
     </span>
 </td>
</tr>
</table>

<!-- 간단한 답글 시작하는 부분 -->
<?=$hide_comment_start?> 
<table border=0 cellspacing=0 cellpadding=0 width=<?=$width?>>
<?=$hide_comment_end?>
