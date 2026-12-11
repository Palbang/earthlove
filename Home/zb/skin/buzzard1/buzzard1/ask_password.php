
<br><br><br>
<table border=0 cellspacing=0 cellpadding=0 width=263><tr>
<td><img src=<?=$dir?>/img/h_left.gif border=0></td>
<td background=<?=$dir?>/img/h_bg.gif width=100%><img src=<?=$dir?>/img/h_bg.gif border=0></td>
<td><img src=<?=$dir?>/img/h_right.gif border=0></td>
</tr></table>


<table border=0 width=250>
<form method=post name=delete action=<?=$target?>>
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
<input type=hidden name=c_no value=<?=$c_no?>>
<tr>
<td align=center><?=$title?><br></td>
</tr>

<tr height=50><td align=center>
<?=$input_password?> 
<br><br><br>
<input type=image src=<?=$dir?>/img/btn_confirm.gif border=0>&nbsp;&nbsp;
<?=$a_list?><img src=<?=$dir?>/img/btn_list.gif border=0></a>&nbsp;&nbsp;
<a href=javascript:void(history.back())><img src=<?=$dir?>/img/btn_back.gif border=0></a>
</td></tr></table>

</form>
