<tr><td height=3 colspan=5>
<table border=0 cellpadding=0 cellspacing=0 width=100% >
<tr><td height=1 bgcolor="#efefef"></td></tr></table>
</td></tr> 
</table> 
 
<div align=center> 
<table border=0 cellspacing=0 width=<?=$width?>> 
<tr>

<td width=1> 
<form method=post name=write action=comment_ok.php> 
<input type=hidden name=page value=<?=$page?>> 
<input type=hidden name=id value=<?=$id?>> 
<input type=hidden name=no value=<?=$no?>> 
<input type=hidden name=select_arrange value=<?=$select_arrange?>> 
<input type=hidden name=desc value=<?=$desc?>> 
<input type=hidden name=page_num value=<?=$page_num?>> 
<input type=hidden name=keyword value="<?=$keyword?>"> 
<input type=hidden name=category value="<?=$category?>"> 
<input type=hidden name=sn value="<?=$sn?>"> 
<input type=hidden name=ss value="<?=$ss?>"> 
<input type=hidden name=sc value="<?=$sc?>"> 
<input type=hidden name=mode value="<?=$mode?>"> 
</td> 

<td align=right>

<table border=0 cellspacing=0 cellpadding=5>
<tr>
  <td>







	
<table border=0 cellspacing=0 cellpadding=1>
  <tr align=center> 
               <td><table border=0 cellspacing=0 cellpadding=0>
  <tr align=center> 
               <td><font class=thm7>Name&nbsp;</font></td>
	  <td nowrap><b><?=$c_name?></b>&nbsp;&nbsp;</td>
	<?=$hide_c_password_start?>
	  <td><font class=thm7>&nbsp;</font></td>
	<?=$hide_c_password_start?>
	  <td><font class=thm7>&nbsp;&nbsp;Password&nbsp;</font></td>
	<?=$hide_c_password_start?>
	  <td><input type=password name=password <?=size(10)?> maxlength=20 class=input style="border-width:1px; border-style:solid;">&nbsp;&nbsp;</td>
	</tr>
	</table>
</td>
	</tr>
  <tr align=center> 
               <td><table border=0 cellspacing=0 cellpadding=1>
  <tr align=center> 
	<?=$hide_c_password_end?>
	  <td>&nbsp;</td>
	 <td><font class=thm7>Memo</font></td>
	  <td><input type=text name=memo <?=size(40)?> maxlength=100 class=input style="border-width:1px; border-style:solid;">&nbsp;&nbsp;</td>
	<?=$hide_c_password_end?>
	  <td><input type=submit class=comment_submit class=submit value='Comment' accesskey="s"></td>
	</tr>
	</table>
</td>
	</tr>
	</table>







</td>
</tr>
</form>
</table>