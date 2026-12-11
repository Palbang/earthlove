</table>
<table border=0 cellspacing=0 cellpadding=0 width=<?=$width?>>
<tr>
<td align=left valign=top style='padding-top:5; font-size:8pt;' class=e>&nbsp;<font face=tahoma><?=$a_list?>List</a>
&nbsp;&nbsp;<?=$a_write?>Write</a>
&nbsp;&nbsp;<?=$a_delete_all?>Delete</a>
</td>
</form>
<td valign=top align=right style='padding-top:5;font-size:7pt;font-family:verdana;'>
<?=$a_prev_page?>&lt;&lt;</a> <?=$print_page?> <?=$a_next_page?>&gt;&gt;</a>
</td>
</tr>
<tr>
<td align=center style='padding-top:5'>
</td>
</tr>
<tr><td height=1></td></tr>
<tr><td align=right colspan=3>
<!-- 폼태그 부분;; 수정하지 않는 것이 좋습니다 -->
<form method=post name=search action=<?=$PHP_SELF?>>
<input type=hidden name=page value=<?=$page?>>
<input type=hidden name=id value=<?=$id?>>
<input type=hidden name=select_arrange value=<?=$select_arrange?>>
<input type=hidden name=desc value=<?=$desc?>>
<input type=hidden name=page_num value=<?=$page_num?>>
<input type=hidden name=selected>
<input type=hidden name=exec>
<input type=hidden name=sn value="on">
<input type=hidden name=ss value="on">
<input type=hidden name=sc value="on">
<input type=hidden name=category value="<?=$category?>">
<!-----------------------------------------------> 
</td></tr>
</table><br>