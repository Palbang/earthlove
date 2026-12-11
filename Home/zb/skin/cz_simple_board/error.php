<div align=center><form><br><br><br>
<?echo $message;?><br><br>
<?  if(!$url)  {?>
  <input type=button value=" Back " onClick=history.go(-1) class="submit2"><?  }  else  {?>
  <input type=image align=absmiddle border=0 src=<?=$dir?>/back.gif onclick=location.href="<?echo $url;?>" onfocus=blur()><?  }?>
   <br><br><br></div>