
<script language="JavaScript">
<!--

	function clearField(field){
		if (field.value == field.defaultValue) {
			field.value = "";
		}
	}

	function checkField(field){
		if (field.value == "") {
			field.value = field.defaultValue;
		}
	}
//-->
</script>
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

<table border=0 cellspacing=0 cellpadding=1 width='<?=$width?>' align='center' bgcolor=''> 
<tr>
<td align='center'>
	<table border=0 cellpadding=0 cellspacing=0  width='100%'> 
	<tr> 
		 <td style='padding-top:5' >
			<img src=<?=$dir?>/img/name_comment.gif border=0><?=$c_name?> 
			 
			 <?=$hide_c_password_start?>
				<img src=<?=$dir?>/img/password_comment.gif border=0>
				<input type=password name=password <?=size(10)?> maxlength=20 class=input>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
			 <?=$hide_c_password_end?>
		  </td>
		  <td align="right"><input type=image src=<?=$dir?>/img/btn_comment.gif border=0 onfocus=blur() accesskey="s" style="cursor:hand"></td> 
	</tr> 
	<tr>
		 <td colspan="2">
			<textarea style="width:100%" name=memo cols=55 rows=3 class=textarea  onBlur="checkField(this)" onFocus="clearField(this)">▒ 간단한 의견을 남겨주세요 ^^ ▒</textarea> 
			
		 </td>
	</tr> 
	</table> 

 </td>
 </tr> 
</form>
</table> 
 

<table border=0 cellspacing=0 cellpadding=0 width='<?=$width?>' align='center'> 
<tr>
 <td height=10></td>
</tr> 
</table>

 
<?=$hide_comment_end?>