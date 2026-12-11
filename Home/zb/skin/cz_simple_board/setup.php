
<table border=0 cellspacing=0 cellpadding=0 width=<?=$width?>><tr>
<td><?=$memo_on_sound?>
 <? 
if($setup[use_category]) 
{ 
?> 
<? include "include/print_category.php"; ?>
<? 
} 
?> </td>
<td align=right style='font-size:7pt;font-color:999999;'><font face=tahoma>
<?=$a_logout?>Logout</a>
<?=$a_setup?>Setup</a>
<?=$a_login?>Login</a>&nbsp;</td></tr>