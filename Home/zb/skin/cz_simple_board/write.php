<br>

<table border=0 cellspacing=2 cellpadding=0>
<tr><td>
<form method=post name=write action=write_ok.php onsubmit="return check_submit();" enctype=multipart/form-data>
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
</td></tr>


<?=$hide_start?>
<tr> 

<td align=right><font class=thm7>Name&nbsp;&nbsp;</td>
<td valign=middle><font class=thm7><input type=text name=name value="<?=$name?>" <?=size(17)?> maxlength=20 class=input>
&nbsp;&nbsp;<font class=thm7>Pass
<input type=password name=password <?=size(17)?> maxlength=20 class=input></td></tr>

<tr><td align=right><font class=thm7>Mail&nbsp;&nbsp;</td>
<td style='font-size:8pt;'> <input type=text name=email value="<?=$email?>" <?=size(46)?> maxlength=200 class=input></td></tr>

<tr><td align=right><font class=thm7>Home&nbsp;&nbsp;</td>
<td style='font-size:8pt;'> <input type=text name=homepage value="<?=$homepage?>" <?=size(46)?> maxlength=200 class=input></td></tr>
<?=$hide_end?>


<tr><td align=right><font class=thm7>Special&nbsp;&nbsp; </td>
<td align=left style='font-size:8pt;font-family:Gulim'><?=$hide_category_start?>
<?=$category_kind?>
<?=$hide_category_end?>&nbsp;&nbsp;
<?=$hide_notice_start?><font class=thm7>notice<input type=checkbox name=notice <?=$notice?> value=1>
<?=$hide_notice_end?>
<?=$hide_html_start?><font class=thm7>html<input type=checkbox name=use_html <?=$use_html?> value=1><?=$hide_html_end?>
<font class=thm7>R.mail<input type=checkbox name=reply_mail <?=$reply_mail?> value=1>
<?=$hide_secret_start?><font class=thm7>Secret<input type=checkbox name=is_secret <?=$secret?> value=1><?=$hide_secret_end?>
</td></tr>

<tr><td align=right><font class=thm7>Title&nbsp;&nbsp;</td>
<td> <input type=text name=subject value="<?=$subject?>" <?=size(46)?> maxlength=200 class=input></td></tr>

<tr><td align=right><font class=thm7>Contents&nbsp;&nbsp;</td>
<td valign=top> <textarea name=memo <?=size2(46)?> rows=10 class=textarea><?=$memo?></textarea></td></tr>

<?=$hide_sitelink1_start?>
<tr><td align=right><font class=thm7>Link 1&nbsp;&nbsp;</td>
<td> <input type=text name=sitelink1 value="<?=$sitelink1?>" <?=size(50)?> maxlength=200 class=input></td></tr>
<?=$hide_sitelink1_end?>

<?=$hide_sitelink2_start?>
<tr><td align=right><font class=thm7>Link 2&nbsp;&nbsp;</td>
<td> <input type=text name=sitelink2 value="<?=$sitelink2?>" <?=size(50)?> maxlength=200 class=input></td></tr>
<?=$hide_sitelink2_end?>
<br><br>
<?=$hide_pds_start?>
<tr><td align=right><font class=thm7>File 1&nbsp;&nbsp;</td>
<td> <input type=file name=file1 <?=size(32)?> maxlength=200 class=input><?=$file_name1?></td></tr>
<tr><td align=right><font class=thm7>File 2&nbsp;&nbsp;</td>
<td> <input type=file name=file2 <?=size(32)?> maxlength=200 class=input><?=$file_name2?></td></tr>
<?=$hide_pds_end?>
<br><br>
<tr><td colspan=2 align=center> <br>
&nbsp;&nbsp;
<input type=submit value="Submit" class=submit2 name="submit">  &nbsp;&nbsp;
<input type=button value=" Back " onClick=history.go(-1) class="submit2"></td>
</tr></table>
