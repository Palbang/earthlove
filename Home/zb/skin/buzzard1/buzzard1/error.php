<form>
<br><br><br>

<table border=0 cellspacing=0 cellpadding=0 width=263>
<tr>
 <td><img src=<?=$dir?>/img/h_left.gif border=0></td>
 <td background=<?=$dir?>/img/h_bg.gif width=100%><img src=<?=$dir?>/img/h_bg.gif border=0></td>
 <td><img src=<?=$dir?>/img/h_right.gif border=0></td>
</tr>
</table>

<table border=0 width=250>
<tr>
    <td align=center height=30>
      <br>
      <font color=red><?echo $message;?></font><br><br>
<?
  if(!$url)
  {
?>

  <center><img src=<?=$dir?>/img/btn_back.gif border=0 onclick=history.back()>

<?
  }
  else
  {
?>

  <div align=center><img src=<?=$dir?>/img/btn_back.gif border=0  onclick=location.href="<?echo $url;?>" >

<?
  }
?>
   <br><br>
 </td>
</tr>
</table>

</form>

<table border0 width=263 cellspacing=0 cellpadding=0>
 <tr><td height=1 colspan=6 background=<?=$dir?>/img/dot.gif><img src=<?=$dir?>/img/dot.gif border=0 height=1></td></tr>
</table>
<br><br>